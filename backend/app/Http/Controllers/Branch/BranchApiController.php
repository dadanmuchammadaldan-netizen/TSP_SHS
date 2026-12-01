<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use Illuminate\Http\JsonResponse;

class BranchApiController extends Controller
{
    public function index(): JsonResponse
    {
        $branches = Branch::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'region', 'address', 'phone']);

        return response()->json([
            'success' => true,
            'message' => 'Daftar cabang aktif PT SHS.',
            'data' => $branches,
        ]);
    }
}
