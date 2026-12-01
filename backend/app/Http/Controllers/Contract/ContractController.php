<?php

namespace App\Http\Controllers\Contract;

use App\Http\Controllers\Controller;
use App\Models\Application\TspApplication;
use App\Models\Contract\TspContract;
use App\Services\Application\TspWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function __construct(private readonly TspWorkflowService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $actor = $request->user();

        $contracts = TspContract::with(['branch', 'farmer', 'application'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->latest()
            ->get();

        return view('contract.index', compact('contracts', 'actor'));
    }

    public function store(Request $request, TspApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'contracted_area_ha' => ['required', 'numeric', 'min:10'],
            'agreed_price_per_kg' => ['required', 'numeric', 'min:1'],
            'seed_debt_amount' => ['nullable', 'numeric', 'min:0'],
            'signed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $contract = $this->workflow->createContract($request->user(), $application, $validated);

        return redirect()->route('contracts.index')
            ->with('success', "Kontrak {$contract->contract_no} berhasil diterbitkan.");
    }
}
