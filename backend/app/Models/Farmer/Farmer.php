<?php

namespace App\Models\Farmer;

use App\Models\Branch\Branch;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Farmer extends Authenticatable
{
    use HasApiTokens;

    public const CATEGORIES = [
        'reguler' => 'Penangkar Reguler (Min. 1 Ha, Tanpa DP)',
        'tsp_1' => 'TSP 1 — Silver (10–20 Ha, DP Rp 5 jt/ha)',
        'tsp_2' => 'TSP 2 — Gold (20–30 Ha, DP Rp 7,5 jt/ha)',
        'tsp_3' => 'TSP 3 — Platinum (30–50 Ha, DP Rp 10 jt/ha)',
        'tsp_4' => 'TSP 4 — Diamond (> 50 Ha, DP Rp 20 jt/ha)',
    ];

    protected $fillable = [
        'branch_id',
        'created_by',
        'farmer_code',
        'full_name',
        'nik',
        'npwp',
        'phone_wa',
        'password',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'address',
        'total_land_area_ha',
        'supplier_category',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'total_land_area_ha' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
