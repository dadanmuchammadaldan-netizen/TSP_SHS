<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FarmerController extends Controller
{
    private function authorizeBranchScope(User $actor, Farmer $farmer): void
    {
        if (! $actor->isCentralRole() && $actor->branch_id !== $farmer->branch_id) {
            abort(403, 'Anda tidak berwenang mengakses data petani cabang lain.');
        }
    }

    public function index(Request $request): View
    {
        $actor = $request->user();
        $branchFilter = $request->query('branch_id');

        $farmers = Farmer::with(['branch', 'creator'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->when($actor->isCentralRole() && $branchFilter, fn ($q) => $q->where('branch_id', $branchFilter))
            ->latest()
            ->get();

        $branches = Branch::where('is_active', true)
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('id', $actor->branch_id))
            ->orderBy('name')
            ->get();

        $categories = Farmer::CATEGORIES;

        return view('farmer.index', compact('farmers', 'branches', 'categories', 'actor', 'branchFilter'));
    }

    public function showJson(Request $request, Farmer $farmer): JsonResponse
    {
        $this->authorizeBranchScope($request->user(), $farmer);

        return response()->json([
            'id' => $farmer->id,
            'farmer_code' => $farmer->farmer_code,
            'branch_id' => $farmer->branch_id,
            'full_name' => $farmer->full_name,
            'nik' => $farmer->nik,
            'npwp' => $farmer->npwp,
            'phone_wa' => $farmer->phone_wa,
            'total_land_area_ha' => $farmer->total_land_area_ha,
            'supplier_category' => $farmer->supplier_category,
            'status' => $farmer->status,
            'address' => $farmer->address,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();

        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:20'],
            'npwp' => ['nullable', 'string', 'max:30'],
            'phone_wa' => ['required', 'string', 'max:25', 'unique:farmers,phone_wa'],
            'password' => ['required', 'string', 'min:6'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'total_land_area_ha' => ['required', 'numeric', 'min:0'],
            'supplier_category' => ['required', Rule::in(array_keys(Farmer::CATEGORIES))],
        ]);

        // Isolasi cabang: user tingkat cabang hanya boleh mendaftarkan petani untuk cabangnya sendiri
        $branchId = (! $actor->isCentralRole() && $actor->branch_id)
            ? $actor->branch_id
            : (int) $validated['branch_id'];

        $branch = Branch::findOrFail($branchId);
        $nextNumber = Farmer::where('branch_id', $branchId)->count() + 1;
        $farmerCode = sprintf('TSP-%s-%04d', $branch->code, $nextNumber);

        Farmer::create([
            'branch_id' => $branchId,
            'created_by' => $actor->id,
            'farmer_code' => $farmerCode,
            'full_name' => $validated['full_name'],
            'nik' => $validated['nik'] ?? null,
            'npwp' => $validated['npwp'] ?? null,
            'phone_wa' => $validated['phone_wa'],
            'password' => Hash::make($validated['password']),
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_account_number' => $validated['bank_account_number'] ?? null,
            'bank_account_name' => $validated['bank_account_name'] ?? null,
            'address' => $validated['address'] ?? null,
            'total_land_area_ha' => $validated['total_land_area_ha'],
            'supplier_category' => $validated['supplier_category'],
            'status' => 'active',
        ]);

        return redirect()->route('farmers.index')->with('success', "Akun petani {$validated['full_name']} ({$farmerCode}) berhasil didaftarkan.");
    }

    public function update(Request $request, Farmer $farmer): RedirectResponse
    {
        $actor = $request->user();
        $this->authorizeBranchScope($actor, $farmer);

        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:20'],
            'npwp' => ['nullable', 'string', 'max:30'],
            'phone_wa' => ['required', 'string', 'max:25', Rule::unique('farmers', 'phone_wa')->ignore($farmer->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'address' => ['nullable', 'string'],
            'total_land_area_ha' => ['required', 'numeric', 'min:0'],
            'supplier_category' => ['required', Rule::in(array_keys(Farmer::CATEGORIES))],
            'status' => ['required', Rule::in(['active', 'inactive', 'blacklisted'])],
        ]);

        $branchId = (! $actor->isCentralRole() && $actor->branch_id)
            ? $actor->branch_id
            : (int) $validated['branch_id'];

        $payload = [
            'branch_id' => $branchId,
            'full_name' => $validated['full_name'],
            'nik' => $validated['nik'] ?? null,
            'npwp' => $validated['npwp'] ?? null,
            'phone_wa' => $validated['phone_wa'],
            'address' => $validated['address'] ?? null,
            'total_land_area_ha' => $validated['total_land_area_ha'],
            'supplier_category' => $validated['supplier_category'],
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $farmer->update($payload);

        return redirect()->route('farmers.index')->with('success', "Data petani {$farmer->full_name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Farmer $farmer): RedirectResponse
    {
        $this->authorizeBranchScope($request->user(), $farmer);

        $name = $farmer->full_name;
        $farmer->tokens()->delete();
        $farmer->delete();

        return redirect()->route('farmers.index')->with('success', "Akun petani {$name} berhasil dihapus.");
    }
}
