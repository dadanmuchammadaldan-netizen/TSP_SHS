<?php

namespace App\Models\DpRequest;

use App\Models\Branch\Branch;
use App\Models\Contract\TspContract;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DpRequest extends Model
{
    public const STATUSES = [
        'pending_no' => 'Menunggu Verifikasi Divisi NO',
        'pending_cash_committee' => 'Menunggu Persetujuan Cash Committee',
        'approved' => 'Disetujui (Siap Transfer ke Cabang)',
        'transferred_to_branch' => 'Dana Ditransfer ke Cabang',
        'paid_to_farmer' => 'DP Dibayarkan ke Petani',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'contract_id',
        'branch_id',
        'farmer_id',
        'requested_by',
        'dp_no',
        'requested_amount',
        'approved_amount',
        'pl3_bpsb_no',
        'ba_negotiation_no',
        'approval_status',
        'disbursed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'approved_amount' => 'decimal:2',
            'disbursed_at' => 'date',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(TspContract::class, 'contract_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class, 'farmer_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DpRequestLog::class, 'dp_request_id')->latest('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->approval_status] ?? $this->approval_status;
    }
}
