<?php

namespace App\Http\Controllers\Settlement;

use App\Http\Controllers\Controller;
use App\Models\Contract\TspContract;
use App\Models\Settlement\Settlement;
use App\Services\Notification\ApprovalNotificationService;
use App\Services\Settlement\SettlementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function __construct(
        private readonly SettlementService $settlementService,
        private readonly ApprovalNotificationService $notifService
    ) {
    }

    public function index(Request $request): View
    {
        $actor = $request->user();
        $pendingOnly = $request->boolean('pending');

        $settlements = Settlement::with(['contract', 'branch', 'farmer'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->when($pendingOnly, function ($q) use ($actor) {
                $stages = $this->notifService->pendingSettlementStages($actor->role_tsp);
                $q->whereIn('status', $stages ?: ['__none__']);
            })
            ->latest()
            ->get();

        $contracts = TspContract::with(['farmer', 'branch'])
            ->where('status', 'active')
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest()
            ->get();

        return view('settlement.index', compact('settlements', 'contracts', 'actor', 'pendingOnly'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contract_id' => ['required', 'exists:tsp_contracts,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $settlement = $this->settlementService->createSettlement(
            $request->user(),
            (int) $validated['contract_id'],
            $validated['notes'] ?? null
        );

        return redirect()->route('settlements.show', $settlement)
            ->with('success', "Rekonsiliasi pelunasan {$settlement->settlement_no} berhasil dibuat.");
    }

    public function show(Request $request, Settlement $settlement): View
    {
        $actor = $request->user();
        if (! $actor->isCentralRole() && $actor->branch_id !== $settlement->branch_id) {
            abort(403, 'Anda tidak berwenang melihat pelunasan cabang lain.');
        }

        $settlement->load([
            'contract.deliveries.qcInspection',
            'contract.dpRequests',
            'branch',
            'farmer',
            'creator',
            'logs.actor',
        ]);
        $canAct = $this->settlementService->canActorAct($actor, $settlement);

        return view('settlement.show', compact('settlement', 'actor', 'canAct'));
    }

    public function action(Request $request, Settlement $settlement): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'performance_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->settlementService->processAction(
            $request->user(),
            $settlement,
            $validated['action'],
            isset($validated['performance_rating']) ? (int) $validated['performance_rating'] : null,
            $validated['notes'] ?? null
        );

        return redirect()->route('settlements.show', $settlement)
            ->with('success', 'Status pelunasan berhasil diperbarui.');
    }
}
