<?php

namespace App\Models\Delivery;

use App\Models\Branch\Branch;
use App\Models\Contract\TspContract;
use App\Models\Farmer\Farmer;
use App\Models\QcInspection\QcInspection;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HarvestDelivery extends Model
{
    protected $fillable = [
        'contract_id',
        'branch_id',
        'farmer_id',
        'received_by',
        'bastb_no',
        'delivery_date',
        'gross_weight_kg',
        'tare_weight_kg',
        'net_weight_kg',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'gross_weight_kg' => 'decimal:2',
            'tare_weight_kg' => 'decimal:2',
            'net_weight_kg' => 'decimal:2',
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

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function qcInspection(): HasOne
    {
        return $this->hasOne(QcInspection::class, 'delivery_id');
    }
}
