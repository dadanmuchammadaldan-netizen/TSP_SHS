<?php

namespace App\Models\Hcm;

use Illuminate\Database\Eloquent\Model;

/**
 * Model STRICT READ-ONLY ke tabel hcm.personal_data.
 */
class HcmPersonalData extends Model
{
    protected $connection = 'hcm';
    protected $table = 'personal_data';
    public $timestamps = false;
}
