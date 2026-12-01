<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Contract\TspContract;
use App\Models\Delivery\HarvestDelivery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();

        $deliveries = HarvestDelivery::with(['contract', 'branch', 'farmer', 'qcInspection'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest('delivery_date')
            ->get();

        $contracts = TspContract::with(['farmer', 'branch'])
            ->where('status', 'active')
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest()
            ->get();

        return view('delivery.index', compact('deliveries', 'contracts', 'actor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();

        $validated = $request->validate([
            'contract_id' => ['required', 'exists:tsp_contracts,id'],
            'delivery_date' => ['required', 'date'],
            'gross_weight_kg' => ['required', 'numeric', 'min:1'],
            'tare_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $contract = TspContract::with('branch')->findOrFail($validated['contract_id']);
        if (! $actor->isCentralRole() && $actor->branch_id !== $contract->branch_id) {
            abort(403, 'Anda tidak berwenang mencatat penerimaan cabang lain.');
        }

        $tare = (float) ($validated['tare_weight_kg'] ?? 0);
        $net = max(0, (float) $validated['gross_weight_kg'] - $tare);
        $seq = HarvestDelivery::where('branch_id', $contract->branch_id)->count() + 1;
        $bastbNo = sprintf('BASTB-%s-%s-%04d', $contract->branch->code, now()->format('Ym'), $seq);

        HarvestDelivery::create([
            'contract_id' => $contract->id,
            'branch_id' => $contract->branch_id,
            'farmer_id' => $contract->farmer_id,
            'received_by' => $actor->id,
            'bastb_no' => $bastbNo,
            'delivery_date' => $validated['delivery_date'],
            'gross_weight_kg' => $validated['gross_weight_kg'],
            'tare_weight_kg' => $tare,
            'net_weight_kg' => $net,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('deliveries.index')->with('success', "Penerimaan CBKS {$bastbNo} berhasil dicatat.");
    }
}
