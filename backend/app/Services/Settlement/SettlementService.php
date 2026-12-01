<?php

namespace App\Services\Settlement;

use App\Models\Contract\TspContract;
use App\Models\Delivery\HarvestDelivery;
use App\Models\DpRequest\DpRequest;
use App\Models\QcInspection\QcInspection;
use App\Models\Settlement\Settlement;
use App\Models\Settlement\SettlementLog;
use App\Models\User\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SettlementService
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
            'roles' => ['superadmin', 'no', 'keuangan', 'admin_cabang', 'kepala_cabang'],
            'next' => 'paid',
        ],
    ];

    public function canActorAct(User $actor, Settlement $settlement): bool
    {
        if (! isset(self::TRANSITIONS[$settlement->status])) {
            return false;
        }

        if (! $actor->isCentralRole() && $actor->branch_id !== $settlement->branch_id) {
            return false;
        }

        return in_array($actor->role_tsp, self::TRANSITIONS[$settlement->status]['roles'], true);
    }

    public function createSettlement(User $actor, int $contractId, ?string $notes = null): Settlement
    {
        $contract = TspContract::with('branch')->findOrFail($contractId);

        if (! $actor->isCentralRole() && $actor->branch_id !== $contract->branch_id) {
            throw ValidationException::withMessages([
                'contract_id' => 'Anda tidak berwenang membuat pelunasan untuk kontrak cabang lain.',
            ]);
        }

        $deliveriesIds = HarvestDelivery::where('contract_id', $contract->id)->pluck('id');
        $qcItems = QcInspection::whereIn('delivery_id', $deliveriesIds)
            ->whereIn('qc_result', ['passed', 'rafaksi'])
            ->get();

        if ($qcItems->isEmpty()) {
            throw ValidationException::withMessages([
                'contract_id' => 'Belum ada hasil QC yang diterima (passed/rafaksi) untuk kontrak ini.',
            ]);
        }

        $totalAcceptedKg = (float) $qcItems->sum('accepted_weight_kg');
        $grossValue = (float) $qcItems->sum(fn (QcInspection $qc) => (float) $qc->accepted_weight_kg * (float) $qc->rafaksi_price_per_kg);

        $seedDebt = (float) $contract->seed_debt_amount;
        $dpPaid = (float) DpRequest::where('contract_id', $contract->id)
            ->whereIn('approval_status', ['transferred_to_branch', 'paid_to_farmer'])
            ->sum(DB::raw('COALESCE(approved_amount, requested_amount)'));

        $netAmount = $grossValue - $seedDebt - $dpPaid;

        return DB::transaction(function () use ($actor, $contract, $totalAcceptedKg, $grossValue, $seedDebt, $dpPaid, $netAmount, $notes) {
            $seq = Settlement::where('branch_id', $contract->branch_id)->count() + 1;
            $settlementNo = sprintf('LNS-%s-%s-%04d', $contract->branch->code, now()->format('Ym'), $seq);

            $settlement = Settlement::create([
                'contract_id' => $contract->id,
                'branch_id' => $contract->branch_id,
                'farmer_id' => $contract->farmer_id,
                'created_by' => $actor->id,
                'settlement_no' => $settlementNo,
                'total_accepted_kg' => $totalAcceptedKg,
                'gross_cbks_value' => $grossValue,
                'seed_debt_deduction' => $seedDebt,
                'dp_deduction' => $dpPaid,
                'net_settlement_amount' => $netAmount,
                'status' => 'pending_no',
                'evaluation_notes' => $notes,
            ]);

            SettlementLog::create([
                'settlement_id' => $settlement->id,
                'actor_user_id' => $actor->id,
                'actor_role' => $actor->role_tsp,
                'from_status' => 'draft',
                'to_status' => 'pending_no',
                'action' => 'submit',
                'notes' => $notes ?? 'Rekonsiliasi pelunasan diajukan ke Divisi NO.',
            ]);

            return $settlement;
        });
    }

    public function processAction(
        User $actor,
        Settlement $settlement,
        string $action,
        ?int $rating = null,
        ?string $notes = null
    ): Settlement {
        if (! $this->canActorAct($actor, $settlement)) {
            throw ValidationException::withMessages([
                'action' => 'Anda tidak memiliki kewenangan pada status pelunasan saat ini.',
            ]);
        }

        $fromStatus = $settlement->status;
        $toStatus = match ($action) {
            'approve' => self::TRANSITIONS[$fromStatus]['next'],
            'reject' => 'rejected',
            default => throw ValidationException::withMessages(['action' => 'Aksi tidak valid.']),
        };

        return DB::transaction(function () use ($actor, $settlement, $fromStatus, $toStatus, $action, $rating, $notes) {
            $updates = ['status' => $toStatus];

            if ($toStatus === 'paid') {
                $updates['paid_at'] = now()->toDateString();
                if ($rating !== null) {
                    $updates['performance_rating'] = $rating;
                }
                if ($notes !== null) {
                    $updates['evaluation_notes'] = $notes;
                }
                $settlement->contract()->update(['status' => 'completed']);
            }

            $settlement->update($updates);

            SettlementLog::create([
                'settlement_id' => $settlement->id,
                'actor_user_id' => $actor->id,
                'actor_role' => $actor->role_tsp,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'action' => $action,
                'notes' => $notes,
            ]);

            return $settlement->fresh(['contract', 'branch', 'farmer', 'logs.actor']);
        });
    }
}
