<?php

namespace App\Models\Settlement;

use App\Models\Branch\Branch;
use App\Models\Contract\TspContract;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Settlement extends Model
{
    public const STATUSES = [
        'pending_no' => 'Menunggu Verifikasi Divisi NO',
        'pending_cash_committee' => 'Menunggu Persetujuan Cash Committee',
        'approved' => 'Disetujui (Siap Transfer Pelunasan)',
        'paid' => 'Lunas Dibayarkan ke Petani',
        'rejected' => 'Ditolak / Perlu Perbaikan',
    ];

    protected $fillable = [
        'contract_id',
        'branch_id',
        'farmer_id',
        'created_by',
        'settlement_no',
        'total_accepted_kg',
        'gross_cbks_value',
        'seed_debt_deduction',
        'dp_deduction',
        'net_settlement_amount',
        'status',
        'paid_at',
        'performance_rating',
        'evaluation_notes',
    ];

    protected function casts(): array
    {
        return [
            'total_accepted_kg' => 'decimal:2',
            'gross_cbks_value' => 'decimal:2',
            'seed_debt_deduction' => 'decimal:2',
            'dp_deduction' => 'decimal:2',
            'net_settlement_amount' => 'decimal:2',
            'paid_at' => 'date',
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SettlementLog::class, 'settlement_id')->latest('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
