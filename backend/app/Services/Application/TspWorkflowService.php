<?php

namespace App\Services\Application;

use App\Models\Application\TspApplication;
use App\Models\Application\TspApplicationLog;
use App\Models\Branch\Branch;
use App\Models\Contract\TspContract;
use App\Models\User\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TspWorkflowService
{
    /**
     * Transisi 8 tahap pengajuan TSP beserta role yang berwenang.
     */
    private const TRANSITIONS = [
        'cabang_review' => [
            'roles' => ['superadmin', 'admin_cabang', 'kepala_cabang'],
            'next' => 'no_review',
        ],
        'no_review' => [
            'roles' => ['superadmin', 'no'],
            'next' => 'scm_review',
        ],
        'scm_review' => [
            'roles' => ['superadmin', 'scm'],
            'next' => 'dirkom_disposition',
        ],
        'dirkom_disposition' => [
            'roles' => ['superadmin', 'dirkom'],
            'next' => 'scm_decree',
        ],
        'scm_decree' => [
            'roles' => ['superadmin', 'scm'],
            'next' => 'no_branch_decree',
        ],
        'no_branch_decree' => [
            'roles' => ['superadmin', 'no'],
            'next' => 'approved',
        ],
        'revision' => [
            'roles' => ['superadmin', 'admin_cabang', 'kepala_cabang'],
            'next' => 'cabang_review',
        ],
    ];

    /**
     * Tarif DP maksimal per hektar sesuai kategori TSP (Slide 6).
     */
    private const DP_RATE_PER_HA = [
        'tsp_1' => 5000000,
        'tsp_2' => 7500000,
        'tsp_3' => 10000000,
        'tsp_4' => 20000000,
    ];

    public function canActorAct(User $actor, TspApplication $app): bool
    {
        if (! isset(self::TRANSITIONS[$app->stage_status])) {
            return false;
        }

        if (! $actor->isCentralRole() && $actor->branch_id !== $app->branch_id) {
            return false;
        }

        return in_array($actor->role_tsp, self::TRANSITIONS[$app->stage_status]['roles'], true);
    }

    public function createApplication(User $actor, array $data): TspApplication
    {
        return DB::transaction(function () use ($actor, $data) {
            $branchId = (! $actor->isCentralRole() && $actor->branch_id)
                ? $actor->branch_id
                : (int) $data['branch_id'];

            $branch = Branch::findOrFail($branchId);
            $seq = TspApplication::where('branch_id', $branchId)->count() + 1;
            $appNo = sprintf('REQ-%s-%s-%04d', $branch->code, now()->format('Ym'), $seq);

            $app = TspApplication::create([
                'branch_id' => $branchId,
                'farmer_id' => $data['farmer_id'],
                'submitted_by' => $actor->id,
                'application_no' => $appNo,
                'proposed_area_ha' => $data['proposed_area_ha'],
                'proposed_tier' => $this->resolveTier((float) $data['proposed_area_ha']),
                'variety' => $data['variety'],
                'planned_plant_date' => $data['planned_plant_date'],
                'planned_harvest_date' => $data['planned_harvest_date'],
                'season_experience_count' => $data['season_experience_count'] ?? 4,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'land_ownership_type' => $data['land_ownership_type'] ?? 'milik_sendiri',
                'stage_status' => 'cabang_review',
                'notes' => $data['notes'] ?? null,
            ]);

            TspApplicationLog::create([
                'application_id' => $app->id,
                'actor_user_id' => $actor->id,
                'actor_role' => $actor->role_tsp,
                'from_stage' => 'draft',
                'to_stage' => 'cabang_review',
                'action' => 'submit',
                'notes' => 'Pengajuan calon mitra TSP didaftarkan.',
            ]);

            return $app;
        });
    }

    public function processAction(User $actor, TspApplication $app, string $action, ?string $notes = null): TspApplication
    {
        if (! $this->canActorAct($actor, $app)) {
            throw ValidationException::withMessages([
                'action' => 'Anda tidak memiliki kewenangan pada tahap saat ini.',
            ]);
        }

        $fromStage = $app->stage_status;
        $toStage = match ($action) {
            'approve' => self::TRANSITIONS[$fromStage]['next'],
            'revision' => 'revision',
            'reject' => 'rejected',
            default => throw ValidationException::withMessages(['action' => 'Aksi tidak dikenal.']),
        };

        return DB::transaction(function () use ($actor, $app, $fromStage, $toStage, $action, $notes) {
            $app->update(['stage_status' => $toStage]);

            TspApplicationLog::create([
                'application_id' => $app->id,
                'actor_user_id' => $actor->id,
                'actor_role' => $actor->role_tsp,
                'from_stage' => $fromStage,
                'to_stage' => $toStage,
                'action' => $action,
                'notes' => $notes,
            ]);

            return $app->fresh(['branch', 'farmer', 'logs.actor', 'contract']);
        });
    }

    public function createContract(User $actor, TspApplication $app, array $data): TspContract
    {
        if ($app->stage_status !== 'approved') {
            throw ValidationException::withMessages([
                'application' => 'Kontrak hanya dapat dibuat setelah pengajuan berstatus Disetujui (Tahap 8).',
            ]);
        }

        if (! $actor->isCentralRole() && $actor->branch_id !== $app->branch_id) {
            throw ValidationException::withMessages([
                'branch' => 'Anda tidak berwenang menerbitkan kontrak untuk cabang lain.',
            ]);
        }

        return DB::transaction(function () use ($actor, $app, $data) {
            $area = (float) ($data['contracted_area_ha'] ?? $app->proposed_area_ha);
            $rate = self::DP_RATE_PER_HA[$app->proposed_tier] ?? 5000000;
            $maxDp = $data['max_dp_amount'] ?? ($area * $rate);

            $seq = TspContract::where('branch_id', $app->branch_id)->count() + 1;
            $contractNo = sprintf('KTR-TSP-%s-%s-%04d', $app->branch->code, now()->format('Ym'), $seq);

            $contract = TspContract::create([
                'application_id' => $app->id,
                'branch_id' => $app->branch_id,
                'farmer_id' => $app->farmer_id,
                'created_by' => $actor->id,
                'contract_no' => $contractNo,
                'contracted_area_ha' => $area,
                'agreed_price_per_kg' => $data['agreed_price_per_kg'],
                'max_dp_amount' => $maxDp,
                'seed_debt_amount' => $data['seed_debt_amount'] ?? 0,
                'signed_at' => $data['signed_at'] ?? now()->toDateString(),
                'status' => 'active',
                'notes' => $data['notes'] ?? null,
            ]);

            $app->update(['stage_status' => 'contracted']);

            TspApplicationLog::create([
                'application_id' => $app->id,
                'actor_user_id' => $actor->id,
                'actor_role' => $actor->role_tsp,
                'from_stage' => 'approved',
                'to_stage' => 'contracted',
                'action' => 'contract',
                'notes' => "Kontrak {$contractNo} ditandatangani.",
            ]);

            return $contract;
        });
    }

    public function resolveTier(float $areaHa): string
    {
        return match (true) {
            $areaHa > 50 => 'tsp_4',
            $areaHa > 30 => 'tsp_3',
            $areaHa > 20 => 'tsp_2',
            default => 'tsp_1',
        };
    }
}
