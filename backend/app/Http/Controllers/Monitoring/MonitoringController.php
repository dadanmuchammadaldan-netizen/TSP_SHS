<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Contract\TspContract;
use App\Models\Monitoring\FieldMonitoring;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();

        $monitorings = FieldMonitoring::with(['contract.farmer', 'branch', 'inspector'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest('activity_date')
            ->get();

        $contracts = TspContract::with(['farmer', 'branch'])
            ->where('status', 'active')
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest()
            ->get();

        return view('monitoring.index', compact('monitorings', 'contracts', 'actor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();

        $validated = $request->validate([
            'contract_id' => ['required', 'exists:tsp_contracts,id'],
            'activity_date' => ['required', 'date'],
            'crop_stage' => ['required', 'string', 'max:100'],
            'crop_condition' => ['required', 'string', 'max:100'],
            'estimated_yield_ton' => ['required', 'numeric', 'min:0'],
            'ready_for_harvest' => ['nullable', 'boolean'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'findings_and_followup' => ['nullable', 'string'],
        ]);

        $contract = TspContract::findOrFail($validated['contract_id']);
        if (! $actor->isCentralRole() && $actor->branch_id !== $contract->branch_id) {
            abort(403, 'Anda tidak berwenang mencatat monitoring kontrak cabang lain.');
        }

        FieldMonitoring::create([
            'contract_id' => $contract->id,
            'branch_id' => $contract->branch_id,
            'inspector_user_id' => $actor->id,
            'activity_date' => $validated['activity_date'],
            'crop_stage' => $validated['crop_stage'],
            'crop_condition' => $validated['crop_condition'],
            'estimated_yield_ton' => $validated['estimated_yield_ton'],
            'ready_for_harvest' => $request->boolean('ready_for_harvest'),
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'findings_and_followup' => $validated['findings_and_followup'] ?? null,
        ]);

        return redirect()->route('monitorings.index')->with('success', 'Laporan monitoring lapangan berhasil disimpan.');
    }
}
