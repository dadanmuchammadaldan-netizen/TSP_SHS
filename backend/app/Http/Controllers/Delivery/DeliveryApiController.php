<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Contract\TspContract;
use App\Models\Delivery\HarvestDelivery;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeliveryApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = HarvestDelivery::with(['contract', 'branch', 'farmer', 'qcInspection'])->latest('delivery_date');

        if ($actor instanceof Farmer) {
            $query->where('farmer_id', $actor->id);
        } elseif ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id) {
            $query->where('branch_id', $actor->branch_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar penerimaan CBKS & BASTB.',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User) || ! in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang', 'qc'], true)) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.', 'data' => null], 403);
        }

        $validated = $request->validate([
            'contract_id' => ['required', 'exists:tsp_contracts,id'],
            'delivery_date' => ['required', 'date'],
            'gross_weight_kg' => ['required', 'numeric', 'min:1'],
            'tare_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $contract = TspContract::with('branch')->findOrFail($validated['contract_id']);
        if (! $actor->isCentralRole() && $actor->branch_id !== $contract->branch_id) {
            return response()->json(['success' => false, 'message' => 'Akses cabang ditolak.', 'data' => null], 403);
        }

        $tare = (float) ($validated['tare_weight_kg'] ?? 0);
        $net = max(0, (float) $validated['gross_weight_kg'] - $tare);
        $seq = HarvestDelivery::where('branch_id', $contract->branch_id)->count() + 1;
        $bastbNo = sprintf('BASTB-%s-%s-%04d', $contract->branch->code, now()->format('Ym'), $seq);

        $delivery = HarvestDelivery::create([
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

        return response()->json([
            'success' => true,
            'message' => 'Penerimaan CBKS berhasil dicatat.',
            'data' => $delivery->load(['contract', 'branch', 'farmer']),
        ], 201);
    }
}
