<?php

namespace App\Models\QcInspection;

use App\Models\Branch\Branch;
use App\Models\Delivery\HarvestDelivery;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QcInspection extends Model
{
    protected $fillable = [
        'delivery_id',
        'branch_id',
        'inspector_user_id',
        'moisture_pct',
        'purity_pct',
        'germination_pct',
        'accepted_weight_kg',
        'rafaksi_price_per_kg',
        'qc_result',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'moisture_pct' => 'decimal:2',
            'purity_pct' => 'decimal:2',
            'germination_pct' => 'decimal:2',
            'accepted_weight_kg' => 'decimal:2',
            'rafaksi_price_per_kg' => 'decimal:2',
        ];
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(HarvestDelivery::class, 'delivery_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_user_id');
    }
}
