<?php

namespace App\Models\Hcm;

use Illuminate\Database\Eloquent\Model;

/**
 * Model STRICT READ-ONLY ke tabel hcm.cv_positions.
 */
class HcmPosition extends Model
{
    protected $connection = 'hcm';
    protected $table = 'cv_positions';
    public $timestamps = false;
}
