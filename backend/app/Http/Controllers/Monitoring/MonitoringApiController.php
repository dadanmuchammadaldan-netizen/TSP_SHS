<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Contract\TspContract;
use App\Models\Farmer\Farmer;
use App\Models\Monitoring\FieldMonitoring;
use App\Models\User\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MonitoringApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = FieldMonitoring::with(['contract.farmer', 'branch', 'inspector'])->latest('activity_date');

        if ($actor instanceof Farmer) {
            $query->whereHas('contract', fn ($q) => $q->where('farmer_id', $actor->id));
        } elseif ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id) {
            $query->where('branch_id', $actor->branch_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar catatan monitoring lapangan.',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User) || ! in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya petugas Cabang/Superadmin yang dapat mencatat monitoring.',
                'data' => null,
            ], 403);
        }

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
            return response()->json(['success' => false, 'message' => 'Akses cabang ditolak.', 'data' => null], 403);
        }

        $monitoring = FieldMonitoring::create([
            'contract_id' => $contract->id,
            'branch_id' => $contract->branch_id,
            'inspector_user_id' => $actor->id,
            'activity_date' => $validated['activity_date'],
            'crop_stage' => $validated['crop_stage'],
            'crop_condition' => $validated['crop_condition'],
            'estimated_yield_ton' => $validated['estimated_yield_ton'],
            'ready_for_harvest' => (bool) ($validated['ready_for_harvest'] ?? false),
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'findings_and_followup' => $validated['findings_and_followup'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Catatan monitoring berhasil disimpan.',
            'data' => $monitoring->load(['contract.farmer', 'branch']),
        ], 201);
    }
}
