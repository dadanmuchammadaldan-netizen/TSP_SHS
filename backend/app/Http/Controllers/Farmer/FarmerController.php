<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use App\Models\Farmer\Farmer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FarmerController extends Controller
{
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
}
