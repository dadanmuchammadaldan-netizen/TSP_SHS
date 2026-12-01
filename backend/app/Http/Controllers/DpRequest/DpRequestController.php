<?php

namespace App\Http\Controllers\DpRequest;

use App\Http\Controllers\Controller;
use App\Models\Contract\TspContract;
use App\Models\DpRequest\DpRequest;
use App\Services\DpRequest\DpWorkflowService;
use App\Services\Notification\ApprovalNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DpRequestController extends Controller
{
    public function __construct(
        private readonly DpWorkflowService $dpService,
        private readonly ApprovalNotificationService $notifService
    ) {
    }

    public function index(Request $request): View
    {
        $actor = $request->user();
        $pendingOnly = $request->boolean('pending');

        $dpRequests = DpRequest::with(['contract', 'branch', 'farmer'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->when($pendingOnly, function ($q) use ($actor) {
                $stages = $this->notifService->pendingDpStages($actor->role_tsp);
                $q->whereIn('approval_status', $stages ?: ['__none__']);
            })
            ->latest()
            ->get();

        $contracts = TspContract::with(['farmer', 'branch'])
            ->where('status', 'active')
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest()
            ->get();

        return view('dp_request.index', compact('dpRequests', 'contracts', 'actor', 'pendingOnly'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contract_id' => ['required', 'exists:tsp_contracts,id'],
            'requested_amount' => ['required', 'numeric', 'min:1'],
            'pl3_bpsb_no' => ['nullable', 'string', 'max:100'],
            'ba_negotiation_no' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $dp = $this->dpService->createRequest($request->user(), $validated);

        return redirect()->route('dp-requests.show', $dp)
            ->with('success', "Pengajuan DP {$dp->dp_no} berhasil dikirim ke Divisi NO.");
    }

    public function show(Request $request, DpRequest $dpRequest): View
    {
        $actor = $request->user();
        if (! $actor->isCentralRole() && $actor->branch_id !== $dpRequest->branch_id) {
            abort(403, 'Anda tidak berwenang melihat pengajuan DP cabang lain.');
        }

        $dpRequest->load(['contract', 'branch', 'farmer', 'requester', 'logs.actor']);
        $canAct = $this->dpService->canActorAct($actor, $dpRequest);

        return view('dp_request.show', compact('dpRequest', 'actor', 'canAct'));
    }

    public function action(Request $request, DpRequest $dpRequest): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'approved_amount' => ['nullable', 'numeric', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->dpService->processAction(
            $request->user(),
            $dpRequest,
            $validated['action'],
            isset($validated['approved_amount']) ? (float) $validated['approved_amount'] : null,
            $validated['notes'] ?? null
        );

        return redirect()->route('dp-requests.show', $dpRequest)
            ->with('success', 'Status pengajuan DP berhasil diperbarui.');
    }
}
