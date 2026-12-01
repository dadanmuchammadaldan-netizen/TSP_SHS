<?php

namespace App\Models\DpRequest;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DpRequestLog extends Model
{
    protected $fillable = [
        'dp_request_id',
        'actor_user_id',
        'actor_role',
        'from_status',
        'to_status',
        'action',
        'notes',
    ];

    public function dpRequest(): BelongsTo
    {
        return $this->belongsTo(DpRequest::class, 'dp_request_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
