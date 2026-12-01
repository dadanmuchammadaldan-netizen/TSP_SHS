<?php

namespace App\Models\Hcm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model STRICT READ-ONLY ke tabel hcm.users di container sipadi-mysql.
 */
class HcmUser extends Model
{
    protected $connection = 'hcm';
    protected $table = 'users';
    public $timestamps = false;

    protected $hidden = ['password'];

    public function personalData(): HasOne
    {
        return $this->hasOne(HcmPersonalData::class, 'user_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(HcmPosition::class, 'user_id');
    }
}
