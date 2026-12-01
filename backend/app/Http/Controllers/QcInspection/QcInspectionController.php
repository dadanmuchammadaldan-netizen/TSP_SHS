<?php

namespace App\Http\Controllers\QcInspection;

use App\Http\Controllers\Controller;
use App\Models\Delivery\HarvestDelivery;
use App\Models\QcInspection\QcInspection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QcInspectionController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();

        $inspections = QcInspection::with(['delivery.farmer', 'delivery.contract', 'branch', 'inspector'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest()
            ->get();

        $pendingDeliveries = HarvestDelivery::with(['farmer', 'contract'])
            ->doesntHave('qcInspection')
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest()
            ->get();

        return view('qc_inspection.index', compact('inspections', 'pendingDeliveries', 'actor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();

        $validated = $request->validate([
            'delivery_id' => ['required', 'exists:harvest_deliveries,id', 'unique:qc_inspections,delivery_id'],
            'moisture_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'purity_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'germination_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'accepted_weight_kg' => ['required', 'numeric', 'min:0'],
            'rafaksi_price_per_kg' => ['required', 'numeric', 'min:0'],
            'qc_result' => ['required', 'in:passed,rafaksi,rejected'],
            'notes' => ['nullable', 'string'],
        ]);

        $delivery = HarvestDelivery::findOrFail($validated['delivery_id']);
        if (! $actor->isCentralRole() && $actor->branch_id !== $delivery->branch_id) {
            abort(403, 'Anda tidak berwenang menguji QC cabang lain.');
        }

        QcInspection::create([
            'delivery_id' => $delivery->id,
            'branch_id' => $delivery->branch_id,
            'inspector_user_id' => $actor->id,
            'moisture_pct' => $validated['moisture_pct'],
            'purity_pct' => $validated['purity_pct'],
            'germination_pct' => $validated['germination_pct'] ?? null,
            'accepted_weight_kg' => $validated['accepted_weight_kg'],
            'rafaksi_price_per_kg' => $validated['rafaksi_price_per_kg'],
            'qc_result' => $validated['qc_result'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('qc-inspections.index')->with('success', "Hasil uji QC untuk {$delivery->bastb_no} berhasil disimpan.");
    }
}
