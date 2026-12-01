<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use App\Models\Hcm\HcmUser;
use App\Models\User\User;
use App\Models\User\UserPermission;
use App\Services\Auth\HcmAuthService;
use App\Services\User\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserRoleController extends Controller
{
    public function __construct(
        private readonly HcmAuthService $authService,
        private readonly PermissionService $permissionService
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $mappedUsers = User::with(['branch', 'permissions'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('npp', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $roles = User::ROLES;

        return view('user.index', compact('mappedUsers', 'branches', 'roles', 'search'));
    }

    /**
     * Endpoint pencarian pegawai HCM via Select2 AJAX agar 373+ data pegawai
     * tidak pernah di-render ke HTML Page Source.
     * Jika kata kunci kosong, tampilkan 5 pegawai pertama agar dropdown tidak kosong.
     */
    public function searchHcm(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $employees = HcmUser::query()
            ->with(['personalData', 'positions'])
            ->where('is_active', true)
            ->when($q !== '', function ($builder) use ($q) {
                $builder->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%")
                        ->orWhereHas('personalData', fn ($pd) => $pd->where('npp', 'like', "%{$q}%"));
                });
            })
            ->orderBy('name')
            ->limit($q === '' ? 5 : 15)
            ->get();

        $results = $employees->map(function (HcmUser $emp) {
            $unit = $emp->positions->last()?->unit;
            $npp = $emp->personalData?->npp;
            $label = $emp->name . ' (' . ($emp->username ?? $emp->email) . ')';
            if ($npp) {
                $label .= ' • NPP: ' . $npp;
            }
            if ($unit) {
                $label .= ' — ' . $unit;
            }

            return ['id' => $emp->id, 'text' => $label];
        });

        return response()->json(['results' => $results]);
    }

    public function assign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hcm_user_id' => ['required', 'integer'],
            'role_tsp' => ['required', Rule::in(array_keys(User::ROLES))],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $hcmUser = HcmUser::with(['personalData', 'positions'])->findOrFail($validated['hcm_user_id']);
        $user = $this->authService->syncShadowUser($hcmUser);

        $user->update([
            'role_tsp' => $validated['role_tsp'],
            'branch_id' => $validated['branch_id'] ?: null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->permissionService->syncDefaultForRole($user);

        return redirect()->route('users.index')->with('success', "Pegawai {$user->name} berhasil didaftarkan & diberi hak akses default role.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_tsp' => ['required', Rule::in(array_keys(User::ROLES))],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($user->id === $request->user()->id && ! $request->boolean('is_active')) {
            return back()->withErrors(['user' => 'Tidak dapat menonaktifkan akun Anda sendiri yang sedang login.']);
        }

        $roleChanged = $user->role_tsp !== $validated['role_tsp'];

        $user->update([
            'role_tsp' => $validated['role_tsp'],
            'branch_id' => $validated['branch_id'] ?: null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($roleChanged || ! $user->permissions()->exists()) {
            $this->permissionService->syncDefaultForRole($user);
        }

        return redirect()->route('users.index')->with('success', "Mapping role {$user->name} berhasil diperbarui.");
    }

    public function permissions(User $user): View
    {
        if (! $user->permissions()->exists()) {
            $this->permissionService->syncDefaultForRole($user);
        }

        $user->load(['branch', 'permissions']);
        $modules = PermissionService::MODULES;
        $userPerms = $user->permissions->keyBy('module');

        return view('user.permissions', compact('user', 'modules', 'userPerms'));
    }

    public function updatePermissions(Request $request, User $user): RedirectResponse
    {
        if ($request->boolean('reset_default')) {
            $this->permissionService->syncDefaultForRole($user);
            return redirect()->route('users.permissions', $user)
                ->with('success', "Hak akses {$user->name} berhasil di-reset ke template default role {$user->roleLabel()}.");
        }

        $inputPerms = $request->input('permissions', []);

        foreach (array_keys(PermissionService::MODULES) as $module) {
            $row = $inputPerms[$module] ?? [];
            UserPermission::updateOrCreate(
                ['user_id' => $user->id, 'module' => $module],
                [
                    'can_view' => ! empty($row['view']),
                    'can_create' => ! empty($row['create']),
                    'can_update' => ! empty($row['update']),
                    'can_delete' => ! empty($row['delete']),
                    'can_approve' => ! empty($row['approve']),
                ]
            );
        }

        return redirect()->route('users.permissions', $user)
            ->with('success', "Matriks hak akses untuk {$user->name} berhasil disimpan.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus mapping akun Anda sendiri yang sedang login.']);
        }

        $name = $user->name;
        $user->tokens()->delete();
        $user->delete();

        return redirect()->route('users.index')->with('success', "Mapping TSP untuk {$name} berhasil dihapus (data di HCM tetap aman).");
    }
}
