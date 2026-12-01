<?php

namespace App\Http\Controllers\DpRequest;

use App\Http\Controllers\Controller;
use App\Models\DpRequest\DpRequest;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use App\Services\DpRequest\DpWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DpRequestApiController extends Controller
{
    public function __construct(private readonly DpWorkflowService $dpService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = DpRequest::with(['contract', 'branch', 'farmer'])->latest();

        if ($actor instanceof Farmer) {
            $query->where('farmer_id', $actor->id);
        } elseif ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id) {
            $query->where('branch_id', $actor->branch_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengajuan Uang Muka (DP).',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User) || ! in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Admin/Kepala Cabang atau Superadmin yang dapat mengajukan DP.',
                'data' => null,
            ], 403);
        }

        $validated = $request->validate([
            'contract_id' => ['required', 'exists:tsp_contracts,id'],
            'requested_amount' => ['required', 'numeric', 'min:1'],
            'pl3_bpsb_no' => ['nullable', 'string', 'max:100'],
            'ba_negotiation_no' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $dp = $this->dpService->createRequest($actor, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan DP berhasil dikirim.',
            'data' => $dp->load(['contract', 'branch', 'farmer']),
        ], 201);
    }

    public function action(Request $request, DpRequest $dpRequest): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User)) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.', 'data' => null], 403);
        }

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'approved_amount' => ['nullable', 'numeric', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = $this->dpService->processAction(
            $actor,
            $dpRequest,
            $validated['action'],
            isset($validated['approved_amount']) ? (float) $validated['approved_amount'] : null,
            $validated['notes'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => 'Status pengajuan DP diperbarui.',
            'data' => $updated,
        ]);
    }
}
