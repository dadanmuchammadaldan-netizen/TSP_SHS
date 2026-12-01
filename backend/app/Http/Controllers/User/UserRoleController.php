<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use App\Models\Hcm\HcmUser;
use App\Models\User\User;
use App\Services\Auth\HcmAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserRoleController extends Controller
{
    public function __construct(private readonly HcmAuthService $authService)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $mappedUsers = User::with('branch')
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

        // Daftar pegawai aktif dari DB hcm (STRICT READ-ONLY) untuk dropdown mapping baru
        $hcmEmployees = HcmUser::query()
            ->with(['personalData', 'positions'])
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(200)
            ->get();

        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $roles = User::ROLES;

        return view('user.index', compact('mappedUsers', 'hcmEmployees', 'branches', 'roles', 'search'));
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

        return redirect()->route('users.index')->with('success', "Role TSP untuk {$user->name} berhasil disimpan.");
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

        $user->update([
            'role_tsp' => $validated['role_tsp'],
            'branch_id' => $validated['branch_id'] ?: null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('users.index')->with('success', "Mapping role {$user->name} berhasil diperbarui.");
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
