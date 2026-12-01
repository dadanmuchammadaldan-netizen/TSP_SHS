<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Branch\Branch;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('branch');

        $farmerQuery = Farmer::query();
        if (! $user->isCentralRole() && $user->branch_id) {
            $farmerQuery->where('branch_id', $user->branch_id);
        }

        $stats = [
            'total_branches' => Branch::where('is_active', true)->count(),
            'total_mapped_users' => User::where('is_active', true)->count(),
            'total_farmers' => (clone $farmerQuery)->count(),
            'active_farmers' => (clone $farmerQuery)->where('status', 'active')->count(),
        ];

        $branches = Branch::withCount('farmers')
            ->when(! $user->isCentralRole() && $user->branch_id, fn ($q) => $q->where('id', $user->branch_id))
            ->orderBy('name')
            ->get();

        $recentFarmers = (clone $farmerQuery)
            ->with('branch')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('user', 'stats', 'branches', 'recentFarmers'));
    }
}
