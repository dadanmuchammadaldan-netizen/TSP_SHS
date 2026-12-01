<?php

namespace App\Models\Application;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TspApplicationLog extends Model
{
    protected $fillable = [
        'application_id',
        'actor_user_id',
        'actor_role',
        'from_stage',
        'to_stage',
        'action',
        'notes',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(TspApplication::class, 'application_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
