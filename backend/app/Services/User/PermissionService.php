<?php

namespace App\Services\User;

use App\Models\User\User;
use App\Models\User\UserPermission;

class PermissionService
{
    /**
     * Daftar modul aplikasi TSP beserta aksi yang tersedia.
     */
    public const MODULES = [
        'dashboard' => ['label' => 'Dashboard', 'actions' => ['view']],
        'farmers' => ['label' => 'Petani Mitra TSP', 'actions' => ['view', 'create', 'update', 'delete']],
        'applications' => ['label' => 'Pengajuan TSP', 'actions' => ['view', 'create', 'approve']],
        'contracts' => ['label' => 'Kontrak TSP', 'actions' => ['view', 'create']],
        'monitorings' => ['label' => 'Monitoring Tanam', 'actions' => ['view', 'create']],
        'dp_requests' => ['label' => 'Uang Muka (DP)', 'actions' => ['view', 'create', 'approve']],
        'deliveries' => ['label' => 'Penerimaan CBKS', 'actions' => ['view', 'create']],
        'qc_inspections' => ['label' => 'Uji QC & Rafaksi', 'actions' => ['view', 'create']],
        'settlements' => ['label' => 'Pelunasan & Evaluasi', 'actions' => ['view', 'create', 'approve']],
        'branches' => ['label' => 'Master Cabang', 'actions' => ['view', 'create', 'update', 'delete']],
        'users' => ['label' => 'Mapping Role & Hak Akses', 'actions' => ['view', 'create', 'update', 'delete']],
    ];

    /**
     * Mengisi hak akses default sesuai role_tsp ketika pegawai pertama kali di-mapping atau di-reset.
     */
    public function syncDefaultForRole(User $user): void
    {
        $matrix = $this->defaultMatrixForRole($user->role_tsp);

        foreach (array_keys(self::MODULES) as $module) {
            $perms = $matrix[$module] ?? [];
            UserPermission::updateOrCreate(
                ['user_id' => $user->id, 'module' => $module],
                [
                    'can_view' => in_array('view', $perms, true),
                    'can_create' => in_array('create', $perms, true),
                    'can_update' => in_array('update', $perms, true),
                    'can_delete' => in_array('delete', $perms, true),
                    'can_approve' => in_array('approve', $perms, true),
                ]
            );
        }
    }

    public function defaultMatrixForRole(string $role): array
    {
        if ($role === 'superadmin') {
            $all = [];
            foreach (self::MODULES as $module => $meta) {
                $all[$module] = $meta['actions'];
            }
            return $all;
        }

        return match ($role) {
            'admin_cabang', 'kepala_cabang' => [
                'dashboard' => ['view'],
                'farmers' => ['view', 'create', 'update', 'delete'],
                'applications' => ['view', 'create', 'approve'],
                'contracts' => ['view', 'create'],
                'monitorings' => ['view', 'create'],
                'dp_requests' => ['view', 'create', 'approve'],
                'deliveries' => ['view', 'create'],
                'qc_inspections' => ['view'],
                'settlements' => ['view', 'create', 'approve'],
            ],
            'staff_cabang' => [
                'dashboard' => ['view'],
                'farmers' => ['view'],
                'applications' => ['view', 'create'],
                'contracts' => ['view'],
                'monitorings' => ['view', 'create'],
                'deliveries' => ['view', 'create'],
            ],
            'qc' => [
                'dashboard' => ['view'],
                'deliveries' => ['view', 'create'],
                'qc_inspections' => ['view', 'create'],
            ],
            'no' => [
                'dashboard' => ['view'],
                'farmers' => ['view'],
                'applications' => ['view', 'approve'],
                'contracts' => ['view'],
                'dp_requests' => ['view', 'approve'],
                'settlements' => ['view', 'approve'],
                'branches' => ['view'],
            ],
            'scm', 'dirkom' => [
                'dashboard' => ['view'],
                'applications' => ['view', 'approve'],
                'contracts' => ['view'],
                'branches' => ['view'],
            ],
            'cash_committee' => [
                'dashboard' => ['view'],
                'dp_requests' => ['view', 'approve'],
                'settlements' => ['view', 'approve'],
            ],
            'keuangan' => [
                'dashboard' => ['view'],
                'contracts' => ['view'],
                'dp_requests' => ['view', 'approve'],
                'settlements' => ['view', 'create', 'approve'],
            ],
            default => [
                'dashboard' => ['view'],
            ],
        };
    }
}
