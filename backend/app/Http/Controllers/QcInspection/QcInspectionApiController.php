<?php

namespace App\Http\Controllers\QcInspection;

use App\Http\Controllers\Controller;
use App\Models\Delivery\HarvestDelivery;
use App\Models\Farmer\Farmer;
use App\Models\QcInspection\QcInspection;
use App\Models\User\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QcInspectionApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = QcInspection::with(['delivery.farmer', 'delivery.contract', 'branch'])->latest();

        if ($actor instanceof Farmer) {
            $query->whereHas('delivery', fn ($q) => $q->where('farmer_id', $actor->id));
        } elseif ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id) {
            $query->where('branch_id', $actor->branch_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar hasil uji QC & rafaksi.',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User) || ! in_array($actor->role_tsp, ['superadmin', 'qc', 'admin_cabang', 'kepala_cabang'], true)) {
            return response()->json(['success' => false, 'message' => 'Hanya Tim QC/Cabang/Superadmin yang dapat menginput QC.', 'data' => null], 403);
        }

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
            return response()->json(['success' => false, 'message' => 'Akses cabang ditolak.', 'data' => null], 403);
        }

        $qc = QcInspection::create([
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

        return response()->json([
            'success' => true,
            'message' => 'Hasil QC berhasil disimpan.',
            'data' => $qc->load(['delivery.farmer', 'branch']),
        ], 201);
    }
}
