<?php

namespace App\Services\Auth;

use App\Models\Branch\Branch;
use App\Models\Farmer\Farmer;
use App\Models\Hcm\HcmUser;
use App\Models\User\User;
use Illuminate\Support\Facades\Hash;

class HcmAuthService
{
    /**
     * Verifikasi login pegawai internal PT SHS ke DB hcm (STRICT READ-ONLY).
     * KEAMANAN: Hanya pegawai yang SUDAH didaftarkan & aktif di tabel tsp.users yang boleh masuk.
     */
    public function attemptInternalLogin(string $login, string $password): ?User
    {
        $hcmUser = HcmUser::query()
            ->with(['personalData', 'positions'])
            ->where('is_active', true)
            ->where(function ($q) use ($login) {
                $q->where('username', $login)
                    ->orWhere('email', $login);
            })
            ->first();

        if (! $hcmUser || ! Hash::check($password, $hcmUser->password)) {
            return null;
        }

        // Tolak login jika pegawai HCM belum didaftarkan di sistem TSP
        $tspUser = User::where('hcm_user_id', $hcmUser->id)
            ->where('is_active', true)
            ->first();

        if (! $tspUser) {
            return null;
        }

        return $this->syncShadowUser($hcmUser);
    }

    /**
     * Sinkronisasi profil pegawai dari DB hcm ke tabel users di DB tsp.
     */
    public function syncShadowUser(HcmUser $hcmUser): User
    {
        $latestPosition = $hcmUser->positions()->latest('id')->first();
        $npp = $hcmUser->personalData?->npp;
        $photo = $hcmUser->personalData?->photo ?: $hcmUser->photo;
        $unit = $latestPosition?->unit;
        $jabatan = $latestPosition?->nama_jabatan;

        $existing = User::where('hcm_user_id', $hcmUser->id)->first();

        $defaultRole = in_array($hcmUser->role, ['superadmin', 'superuser'], true)
            ? 'superadmin'
            : 'staff_cabang';

        $matchedBranchId = $existing?->branch_id;
        if (! $matchedBranchId && $unit) {
            $matchedBranchId = Branch::query()
                ->whereNotNull('hcm_unit_keyword')
                ->get()
                ->first(fn (Branch $b) => str_contains(strtolower($unit), strtolower($b->hcm_unit_keyword)))
                ?->id;
        }

        return User::updateOrCreate(
            ['hcm_user_id' => $hcmUser->id],
            [
                'name' => $hcmUser->name,
                'username' => $hcmUser->username,
                'email' => $hcmUser->email,
                'npp' => $npp,
                'photo' => $photo,
                'hcm_unit' => $unit,
                'hcm_jabatan' => $jabatan,
                'branch_id' => $matchedBranchId,
                'role_tsp' => $existing?->role_tsp ?? $defaultRole,
                'is_active' => $existing ? $existing->is_active : true,
                'last_synced_at' => now(),
            ]
        );
    }

    /**
     * Verifikasi login petani mitra TSP langsung ke DB tsp.
     */
    public function attemptFarmerLogin(string $phoneWa, string $password): ?Farmer
    {
        $farmer = Farmer::query()
            ->with('branch')
            ->where('phone_wa', $phoneWa)
            ->where('status', 'active')
            ->first();

        if (! $farmer || ! Hash::check($password, $farmer->password)) {
            return null;
        }

        return $farmer;
    }
}
