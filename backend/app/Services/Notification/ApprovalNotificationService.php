<?php

namespace App\Services\Notification;

use App\Models\Application\TspApplication;
use App\Models\DpRequest\DpRequest;
use App\Models\Settlement\Settlement;
use App\Models\User\User;

class ApprovalNotificationService
{
    public function pendingApplicationStages(string $role): array
    {
        return match ($role) {
            'superadmin' => ['cabang_review', 'revision', 'no_review', 'scm_review', 'dirkom_disposition', 'scm_decree', 'no_branch_decree', 'approved'],
            'admin_cabang', 'kepala_cabang' => ['cabang_review', 'revision', 'approved'],
            'no' => ['no_review', 'no_branch_decree'],
            'scm' => ['scm_review', 'scm_decree'],
            'dirkom' => ['dirkom_disposition'],
            default => [],
        };
    }

    public function pendingDpStages(string $role): array
    {
        return match ($role) {
            'superadmin' => ['pending_no', 'pending_cash_committee', 'approved', 'transferred_to_branch'],
            'no' => ['pending_no', 'approved'],
            'cash_committee' => ['pending_cash_committee'],
            'keuangan' => ['approved', 'transferred_to_branch'],
            'admin_cabang', 'kepala_cabang' => ['transferred_to_branch'],
            default => [],
        };
    }

    public function pendingSettlementStages(string $role): array
    {
        return match ($role) {
            'superadmin' => ['pending_no', 'pending_cash_committee', 'approved'],
            'no' => ['pending_no', 'approved'],
            'cash_committee' => ['pending_cash_committee'],
            'keuangan', 'admin_cabang', 'kepala_cabang' => ['approved'],
            default => [],
        };
    }

    /**
     * Menghitung antrean persetujuan yang membutuhkan tindakan user saat ini.
     */
    public function getSummaryForUser(User $user): array
    {
        $role = $user->role_tsp;
        $isCentral = $user->isCentralRole();

        $appStages = $this->pendingApplicationStages($role);
        $appCount = 0;
        if (! empty($appStages) && $user->hasPermission('applications', 'view')) {
            $appCount = TspApplication::query()
                ->whereIn('stage_status', $appStages)
                ->when(! $isCentral && $user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
                ->count();
        }

        $dpStages = $this->pendingDpStages($role);
        $dpCount = 0;
        if (! empty($dpStages) && $user->hasPermission('dp_requests', 'view')) {
            $dpCount = DpRequest::query()
                ->whereIn('approval_status', $dpStages)
                ->when(! $isCentral && $user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
                ->count();
        }

        $settlementStages = $this->pendingSettlementStages($role);
        $settlementCount = 0;
        if (! empty($settlementStages) && $user->hasPermission('settlements', 'view')) {
            $settlementCount = Settlement::query()
                ->whereIn('status', $settlementStages)
                ->when(! $isCentral && $user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
                ->count();
        }

        return [
            'applications' => $appCount,
            'dp_requests' => $dpCount,
            'settlements' => $settlementCount,
            'total' => $appCount + $dpCount + $settlementCount,
        ];
    }
}
