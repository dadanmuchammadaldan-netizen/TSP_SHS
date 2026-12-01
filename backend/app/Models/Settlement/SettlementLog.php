<?php

namespace App\Models\Settlement;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettlementLog extends Model
{
    protected $fillable = [
        'settlement_id',
        'actor_user_id',
        'actor_role',
        'from_status',
        'to_status',
        'action',
        'notes',
    ];

    public function settlement(): BelongsTo
    {
        return $this->belongsTo(Settlement::class, 'settlement_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
