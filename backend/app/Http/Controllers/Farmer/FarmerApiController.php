<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class FarmerApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();

        if ($actor instanceof Farmer) {
            return response()->json([
                'success' => true,
                'message' => 'Data akun petani.',
                'data' => [$actor->load('branch')],
            ]);
        }

        /** @var User $actor */
        $farmers = Farmer::with('branch')
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->when($actor->isCentralRole() && $request->query('branch_id'), fn ($q, $b) => $q->where('branch_id', $b))
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar petani mitra TSP.',
            'data' => $farmers,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();

        if (! ($actor instanceof User) || ! in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Admin Cabang atau Superadmin yang dapat mendaftarkan petani.',
                'data' => null,
            ], 403);
        }

        $validated = $request->validate([
            'branch_id' => ['nullable', 'exists:branches,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:20'],
            'npwp' => ['nullable', 'string', 'max:30'],
            'phone_wa' => ['required', 'string', 'max:25', 'unique:farmers,phone_wa'],
            'password' => ['required', 'string', 'min:6'],
            'total_land_area_ha' => ['required', 'numeric', 'min:0'],
            'supplier_category' => ['required', Rule::in(array_keys(Farmer::CATEGORIES))],
            'address' => ['nullable', 'string'],
        ]);

        $branchId = (! $actor->isCentralRole() && $actor->branch_id)
            ? $actor->branch_id
            : (int) ($validated['branch_id'] ?? $actor->branch_id);

        if (! $branchId) {
            return response()->json([
                'success' => false,
                'message' => 'Cabang (branch_id) wajib diisi.',
                'data' => null,
            ], 422);
        }

        $branch = Branch::findOrFail($branchId);
        $nextNumber = Farmer::where('branch_id', $branchId)->count() + 1;
        $farmerCode = sprintf('TSP-%s-%04d', $branch->code, $nextNumber);

        $farmer = Farmer::create([
            'branch_id' => $branchId,
            'created_by' => $actor->id,
            'farmer_code' => $farmerCode,
            'full_name' => $validated['full_name'],
            'nik' => $validated['nik'] ?? null,
            'npwp' => $validated['npwp'] ?? null,
            'phone_wa' => $validated['phone_wa'],
            'password' => Hash::make($validated['password']),
            'address' => $validated['address'] ?? null,
            'total_land_area_ha' => $validated['total_land_area_ha'],
            'supplier_category' => $validated['supplier_category'],
            'status' => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Petani berhasil didaftarkan.',
            'data' => $farmer->load('branch'),
        ], 201);
    }
}
