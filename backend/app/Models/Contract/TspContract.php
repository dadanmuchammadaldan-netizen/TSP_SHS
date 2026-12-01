<?php

namespace App\Models\Contract;

use App\Models\Application\TspApplication;
use App\Models\Branch\Branch;
use App\Models\Delivery\HarvestDelivery;
use App\Models\DpRequest\DpRequest;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TspContract extends Model
{
    protected $fillable = [
        'application_id',
        'branch_id',
        'farmer_id',
        'created_by',
        'contract_no',
        'contracted_area_ha',
        'agreed_price_per_kg',
        'max_dp_amount',
        'seed_debt_amount',
        'signed_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'contracted_area_ha' => 'decimal:2',
            'agreed_price_per_kg' => 'decimal:2',
            'max_dp_amount' => 'decimal:2',
            'seed_debt_amount' => 'decimal:2',
            'signed_at' => 'date',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(TspApplication::class, 'application_id');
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

    public function deliveries(): HasMany
    {
        return $this->hasMany(HarvestDelivery::class, 'contract_id');
    }

    public function dpRequests(): HasMany
    {
        return $this->hasMany(DpRequest::class, 'contract_id');
    }
}
