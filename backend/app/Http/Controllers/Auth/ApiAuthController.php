<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Farmer\Farmer;
use App\Services\Auth\HcmAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiAuthController extends Controller
{
    public function __construct(private readonly HcmAuthService $authService)
    {
    }

    public function loginInternal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $this->authService->attemptInternalLogin(
            $validated['login'],
            $validated['password']
        );

        if (! $user || ! $user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Kredensial pegawai HCM tidak valid atau akun nonaktif.',
                'data' => null,
            ], 401);
        }

        $user->load(['branch', 'permissions']);
        $token = $user->createToken($validated['device_name'] ?? 'flutter_app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login pegawai internal berhasil.',
            'data' => [
                'token' => $token,
                'user_type' => 'internal',
                'user' => [
                    'id' => $user->id,
                    'hcm_user_id' => $user->hcm_user_id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'npp' => $user->npp,
                    'role_tsp' => $user->role_tsp,
                    'role_label' => $user->roleLabel(),
                    'branch' => $user->branch ? [
                        'id' => $user->branch->id,
                        'code' => $user->branch->code,
                        'name' => $user->branch->name,
                        'region' => $user->branch->region,
                    ] : null,
                    'permissions' => $user->permissions->keyBy('module'),
                ],
            ],
        ]);
    }

    public function loginPetani(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone_wa' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $farmer = $this->authService->attemptFarmerLogin(
            $validated['phone_wa'],
            $validated['password']
        );

        if (! $farmer) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor WhatsApp atau password petani tidak valid.',
                'data' => null,
            ], 401);
        }

        $token = $farmer->createToken($validated['device_name'] ?? 'flutter_farmer')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login petani TSP berhasil.',
            'data' => [
                'token' => $token,
                'user_type' => 'farmer',
                'user' => [
                    'id' => $farmer->id,
                    'farmer_code' => $farmer->farmer_code,
                    'full_name' => $farmer->full_name,
                    'phone_wa' => $farmer->phone_wa,
                    'supplier_category' => $farmer->supplier_category,
                    'total_land_area_ha' => $farmer->total_land_area_ha,
                    'status' => $farmer->status,
                    'branch' => $farmer->branch ? [
                        'id' => $farmer->branch->id,
                        'code' => $farmer->branch->code,
                        'name' => $farmer->branch->name,
                        'region' => $farmer->branch->region,
                    ] : null,
                ],
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $actor = $request->user();

        if ($actor instanceof Farmer) {
            $actor->load(['branch', 'permissions']);
            return response()->json([
                'success' => true,
                'message' => 'Profil petani.',
                'data' => [
                    'user_type' => 'farmer',
                    'user' => $actor,
                ],
            ]);
        }

        $actor->load(['branch', 'permissions']);

        return response()->json([
            'success' => true,
            'message' => 'Profil pegawai internal.',
            'data' => [
                'user_type' => 'internal',
                'user' => $actor,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
            'data' => null,
        ]);
    }
}
