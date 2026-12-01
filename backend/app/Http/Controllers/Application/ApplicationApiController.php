<?php

namespace App\Http\Controllers\Application;

use App\Http\Controllers\Controller;
use App\Models\Application\TspApplication;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use App\Services\Application\TspWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationApiController extends Controller
{
    public function __construct(private readonly TspWorkflowService $workflow)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();

        $query = TspApplication::with(['branch', 'farmer', 'contract'])->latest();

        if ($actor instanceof Farmer) {
            $query->where('farmer_id', $actor->id);
        } elseif ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id) {
            $query->where('branch_id', $actor->branch_id);
        }

        if ($stage = $request->query('stage_status')) {
            $query->where('stage_status', $stage);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengajuan TSP.',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User) || ! in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya petugas Cabang/Superadmin yang dapat membuat pengajuan.',
                'data' => null,
            ], 403);
        }

        $validated = $request->validate([
            'branch_id' => ['nullable', 'exists:branches,id'],
            'farmer_id' => ['required', 'exists:farmers,id'],
            'proposed_area_ha' => ['required', 'numeric', 'min:10'],
            'variety' => ['required', 'string', 'max:120'],
            'planned_plant_date' => ['required', 'date'],
            'planned_harvest_date' => ['required', 'date', 'after:planned_plant_date'],
            'season_experience_count' => ['nullable', 'integer', 'min:4'],
            'land_ownership_type' => ['nullable', 'in:milik_sendiri,sewa'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['branch_id'] = $validated['branch_id'] ?? $actor->branch_id;
        $app = $this->workflow->createApplication($actor, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan TSP berhasil dibuat.',
            'data' => $app->load(['branch', 'farmer', 'logs']),
        ], 201);
    }

    public function show(Request $request, TspApplication $application): JsonResponse
    {
        $actor = $request->user();
        if ($actor instanceof Farmer && $actor->id !== $application->farmer_id) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.', 'data' => null], 403);
        }
        if ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id !== $application->branch_id) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.', 'data' => null], 403);
        }

        $application->load(['branch', 'farmer', 'logs.actor', 'contract']);

        return response()->json([
            'success' => true,
            'message' => 'Detail pengajuan TSP.',
            'data' => [
                'application' => $application,
                'can_act' => $actor instanceof User ? $this->workflow->canActorAct($actor, $application) : false,
            ],
        ]);
    }

    public function action(Request $request, TspApplication $application): JsonResponse
    {
        $actor = $request->user();
        if (! ($actor instanceof User)) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.', 'data' => null], 403);
        }

        $validated = $request->validate([
            'action' => ['required', 'in:approve,revision,reject'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = $this->workflow->processAction(
            $actor,
            $application,
            $validated['action'],
            $validated['notes'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => 'Tahapan pengajuan berhasil diperbarui.',
            'data' => $updated,
        ]);
    }
}
