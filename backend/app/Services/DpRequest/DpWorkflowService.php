<?php

namespace App\Services\DpRequest;

use App\Models\Contract\TspContract;
use App\Models\DpRequest\DpRequest;
use App\Models\DpRequest\DpRequestLog;
use App\Models\User\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DpWorkflowService
{
    private const TRANSITIONS = [
        'pending_no' => [
            'roles' => ['superadmin', 'no'],
            'next' => 'pending_cash_committee',
        ],
        'pending_cash_committee' => [
            'roles' => ['superadmin', 'cash_committee'],
            'next' => 'approved',
        ],
        'approved' => [
            'roles' => ['superadmin', 'no', 'keuangan'],
            'next' => 'transferred_to_branch',
        ],
        'transferred_to_branch' => [
            'roles' => ['superadmin', 'admin_cabang', 'kepala_cabang', 'keuangan'],
            'next' => 'paid_to_farmer',
        ],
    ];

    public function canActorAct(User $actor, DpRequest $dp): bool
    {
        if (! isset(self::TRANSITIONS[$dp->approval_status])) {
            return false;
        }

        if (! $actor->isCentralRole() && $actor->branch_id !== $dp->branch_id) {
            return false;
        }

        return in_array($actor->role_tsp, self::TRANSITIONS[$dp->approval_status]['roles'], true);
    }

    public function createRequest(User $actor, array $data): DpRequest
    {
        $contract = TspContract::with('branch')->findOrFail($data['contract_id']);

        if (! $actor->isCentralRole() && $actor->branch_id !== $contract->branch_id) {
            throw ValidationException::withMessages([
                'contract_id' => 'Anda tidak berwenang mengajukan DP untuk kontrak cabang lain.',
            ]);
        }

        $totalExisting = (float) DpRequest::where('contract_id', $contract->id)
            ->where('approval_status', '!=', 'rejected')
            ->sum('requested_amount');

        if (($totalExisting + (float) $data['requested_amount']) > (float) $contract->max_dp_amount) {
            throw ValidationException::withMessages([
                'requested_amount' => 'Total pengajuan DP melebihi plafon maksimal kontrak (Rp ' . number_format((float) $contract->max_dp_amount, 0, ',', '.') . ').',
            ]);
        }

        return DB::transaction(function () use ($actor, $contract, $data) {
            $seq = DpRequest::where('branch_id', $contract->branch_id)->count() + 1;
            $dpNo = sprintf('DP-%s-%s-%04d', $contract->branch->code, now()->format('Ym'), $seq);

            $dp = DpRequest::create([
                'contract_id' => $contract->id,
                'branch_id' => $contract->branch_id,
                'farmer_id' => $contract->farmer_id,
                'requested_by' => $actor->id,
                'dp_no' => $dpNo,
                'requested_amount' => $data['requested_amount'],
                'pl3_bpsb_no' => $data['pl3_bpsb_no'] ?? null,
                'ba_negotiation_no' => $data['ba_negotiation_no'] ?? null,
                'approval_status' => 'pending_no',
                'notes' => $data['notes'] ?? null,
            ]);

            DpRequestLog::create([
                'dp_request_id' => $dp->id,
                'actor_user_id' => $actor->id,
                'actor_role' => $actor->role_tsp,
                'from_status' => 'draft',
                'to_status' => 'pending_no',
                'action' => 'submit',
                'notes' => 'Pengajuan DP diajukan oleh Cabang ke Divisi NO.',
            ]);

            return $dp;
        });
    }

    public function processAction(User $actor, DpRequest $dp, string $action, ?float $approvedAmount = null, ?string $notes = null): DpRequest
    {
        if (! $this->canActorAct($actor, $dp)) {
            throw ValidationException::withMessages([
                'action' => 'Anda tidak memiliki kewenangan pada status DP saat ini.',
            ]);
        }

        $fromStatus = $dp->approval_status;
        $toStatus = match ($action) {
            'approve' => self::TRANSITIONS[$fromStatus]['next'],
            'reject' => 'rejected',
            default => throw ValidationException::withMessages(['action' => 'Aksi tidak valid.']),
        };

        return DB::transaction(function () use ($actor, $dp, $fromStatus, $toStatus, $action, $approvedAmount, $notes) {
            $updates = ['approval_status' => $toStatus];

            if ($toStatus === 'approved') {
                $updates['approved_amount'] = $approvedAmount ?? $dp->requested_amount;
            }
            if ($toStatus === 'paid_to_farmer') {
                $updates['disbursed_at'] = now()->toDateString();
            }

            $dp->update($updates);

            DpRequestLog::create([
                'dp_request_id' => $dp->id,
                'actor_user_id' => $actor->id,
                'actor_role' => $actor->role_tsp,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'action' => $action,
                'notes' => $notes,
            ]);

            return $dp->fresh(['contract', 'branch', 'farmer', 'logs.actor']);
        });
    }
}
