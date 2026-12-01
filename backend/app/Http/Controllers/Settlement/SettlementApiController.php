<?php

namespace App\Http\Controllers\Settlement;

use App\Http\Controllers\Controller;
use App\Models\Farmer\Farmer;
use App\Models\Settlement\Settlement;
use App\Models\User\User;
use App\Services\Settlement\SettlementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettlementApiController extends Controller
{
    public function __construct(private readonly SettlementService $settlementService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = Settlement::with(['contract', 'branch', 'farmer'])->latest();

        if ($actor instanceof Farmer) {
            $query->where('farmer_id', $actor->id);
        } elseif ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id) {
            $query->where('branch_id', $actor->branch_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar rekonsiliasi & pelunasan TSP.',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User) || ! in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'keuangan'], true)) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.', 'data' => null], 403);
        }

        $validated = $request->validate([
            'contract_id' => ['required', 'exists:tsp_contracts,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $settlement = $this->settlementService->createSettlement(
            $actor,
            (int) $validated['contract_id'],
            $validated['notes'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => 'Rekonsiliasi pelunasan berhasil dibuat.',
            'data' => $settlement->load(['contract', 'branch', 'farmer']),
        ], 201);
    }

    public function action(Request $request, Settlement $settlement): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User)) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.', 'data' => null], 403);
        }

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'performance_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = $this->settlementService->processAction(
            $actor,
            $settlement,
            $validated['action'],
            isset($validated['performance_rating']) ? (int) $validated['performance_rating'] : null,
            $validated['notes'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => 'Status pelunasan berhasil diperbarui.',
            'data' => $updated,
        ]);
    }
}
