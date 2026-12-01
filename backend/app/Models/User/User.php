<?php

namespace App\Models\User;

use App\Models\Branch\Branch;
use App\Models\Farmer\Farmer;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    public const ROLES = [
        'superadmin' => 'Superadmin TSP (Pusat)',
        'admin_cabang' => 'Admin Cabang',
        'kepala_cabang' => 'Kepala Cabang',
        'staff_cabang' => 'Staff Pengawalan Cabang',
        'qc' => 'Tim QC / Gudang Cabang',
        'no' => 'Divisi National Operation (NO)',
        'scm' => 'Divisi Supply Chain Management (SCM)',
        'dirkom' => 'Direksi (Dirkom)',
        'cash_committee' => 'Cash Committee',
        'keuangan' => 'Keuangan',
    ];

    public const CENTRAL_ROLES = [
        'superadmin',
        'no',
        'scm',
        'dirkom',
        'cash_committee',
        'keuangan',
    ];

    protected $fillable = [
        'hcm_user_id',
        'branch_id',
        'name',
        'username',
        'email',
        'npp',
        'photo',
        'hcm_unit',
        'hcm_jabatan',
        'role_tsp',
        'is_active',
        'last_synced_at',
    ];

    protected $hidden = [
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_synced_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function registeredFarmers(): HasMany
    {
        return $this->hasMany(Farmer::class, 'created_by');
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(UserPermission::class, 'user_id');
    }

    public function hasPermission(string $module, string $action = 'view'): bool
    {
        if ($this->role_tsp === 'superadmin') {
            return true;
        }

        $column = 'can_' . $action;
        $perm = $this->permissions->firstWhere('module', $module);

        if (! $perm) {
            return false;
        }

        return (bool) ($perm->{$column} ?? false);
    }

    public function isCentralRole(): bool
    {
        return in_array($this->role_tsp, self::CENTRAL_ROLES, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role_tsp] ?? $this->role_tsp;
    }

    public function photoUrl(): ?string
    {
        $base = rtrim((string) config('services.hcm.photo_base_url', ''), '/');
        if ($base === '' || empty($this->photo)) {
            return null;
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }

        return $base . '/' . ltrim($this->photo, '/');
    }
}
