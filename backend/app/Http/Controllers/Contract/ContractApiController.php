<?php

namespace App\Http\Controllers\Contract;

use App\Http\Controllers\Controller;
use App\Models\Contract\TspContract;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContractApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = TspContract::with(['branch', 'farmer', 'application'])->latest();

        if ($actor instanceof Farmer) {
            $query->where('farmer_id', $actor->id);
        } elseif ($actor instanceof User && ! $actor->isCentralRole() && $actor->branch_id) {
            $query->where('branch_id', $actor->branch_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar kontrak TSP.',
            'data' => $query->get(),
        ]);
    }
}
