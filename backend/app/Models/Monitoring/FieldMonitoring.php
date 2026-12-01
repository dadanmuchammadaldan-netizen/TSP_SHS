<?php

namespace App\Models\Monitoring;

use App\Models\Branch\Branch;
use App\Models\Contract\TspContract;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FieldMonitoring extends Model
{
    protected $fillable = [
        'contract_id',
        'branch_id',
        'inspector_user_id',
        'activity_date',
        'crop_stage',
        'crop_condition',
        'estimated_yield_ton',
        'ready_for_harvest',
        'latitude',
        'longitude',
        'photo_path',
        'findings_and_followup',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'estimated_yield_ton' => 'decimal:2',
            'ready_for_harvest' => 'boolean',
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

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_user_id');
    }
}
