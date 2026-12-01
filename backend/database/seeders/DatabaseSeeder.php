<?php

namespace Database\Seeders;

use App\Models\Branch\Branch;
use App\Models\Hcm\HcmUser;
use App\Models\User\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'code' => 'SKM',
                'name' => 'Cabang Sukamandi',
                'region' => 'Jawa Barat',
                'hcm_unit_keyword' => 'Sukamandi',
                'address' => 'Jl. Raya Sukamandi, Subang, Jawa Barat',
                'is_active' => true,
            ],
            [
                'code' => 'JTG',
                'name' => 'Cabang Jawa Tengah',
                'region' => 'Jawa Tengah',
                'hcm_unit_keyword' => 'Jawa Tengah',
                'address' => 'Kantor Cabang Jawa Tengah',
                'is_active' => true,
            ],
            [
                'code' => 'PAP',
                'name' => 'Cabang Papua',
                'region' => 'Papua',
                'hcm_unit_keyword' => 'Papua',
                'address' => 'Kantor Cabang Papua',
                'is_active' => true,
            ],
            [
                'code' => 'PST',
                'name' => 'Kantor Pusat',
                'region' => 'DKI Jakarta',
                'hcm_unit_keyword' => 'Pusat',
                'address' => 'Kantor Pusat PT Sang Hyang Seri, Jakarta',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $data) {
            Branch::updateOrCreate(['code' => $data['code']], $data);
        }

        // Sinkronkan 1 akun superadmin awal dari DB hcm (read-only) jika tersedia
        try {
            $hcmAdmin = HcmUser::query()
                ->where('is_active', true)
                ->whereIn('role', ['superadmin', 'superuser', 'admin'])
                ->first();

            if ($hcmAdmin) {
                User::updateOrCreate(
                    ['hcm_user_id' => $hcmAdmin->id],
                    [
                        'name' => $hcmAdmin->name,
                        'username' => $hcmAdmin->username,
                        'email' => $hcmAdmin->email,
                        'role_tsp' => 'superadmin',
                        'is_active' => true,
                        'last_synced_at' => now(),
                    ]
                );
            }
        } catch (\Throwable $e) {
            // Abaikan jika container sipadi-mysql belum aktif saat seeding
        }
    }
}
