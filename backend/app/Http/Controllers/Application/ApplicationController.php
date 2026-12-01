<?php

namespace App\Http\Controllers\Application;

use App\Http\Controllers\Controller;
use App\Models\Application\TspApplication;
use App\Models\Branch\Branch;
use App\Models\Farmer\Farmer;
use App\Services\Application\TspWorkflowService;
use App\Services\Notification\ApprovalNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        private readonly TspWorkflowService $workflow,
        private readonly ApprovalNotificationService $notifService
    ) {
    }

    public function index(Request $request): View
    {
        $actor = $request->user();
        $stageFilter = $request->query('stage');
        $pendingOnly = $request->boolean('pending');

        $applications = TspApplication::with(['branch', 'farmer'])
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->when($pendingOnly, function ($q) use ($actor) {
                $stages = $this->notifService->pendingApplicationStages($actor->role_tsp);
                $q->whereIn('stage_status', $stages ?: ['__none__']);
            })
            ->when(! $pendingOnly && $stageFilter, fn ($q) => $q->where('stage_status', $stageFilter))
            ->latest()
            ->get();

        $stages = TspApplication::STAGES;

        return view('application.index', compact('applications', 'stages', 'actor', 'stageFilter', 'pendingOnly'));
    }

    public function create(Request $request): View
    {
        $actor = $request->user();

        $branches = Branch::where('is_active', true)
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('id', $actor->branch_id))
            ->orderBy('name')
            ->get();

        $farmers = Farmer::where('status', 'active')
            ->when(! $actor->isCentralRole() && $actor->branch_id, fn ($q) => $q->where('branch_id', $actor->branch_id))
            ->orderBy('full_name')
            ->get();

        return view('application.create', compact('branches', 'farmers', 'actor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'farmer_id' => ['required', 'exists:farmers,id'],
            'proposed_area_ha' => ['required', 'numeric', 'min:10'],
            'variety' => ['required', 'string', 'max:120'],
            'planned_plant_date' => ['required', 'date'],
            'planned_harvest_date' => ['required', 'date', 'after:planned_plant_date'],
            'season_experience_count' => ['required', 'integer', 'min:4'],
            'land_ownership_type' => ['required', 'in:milik_sendiri,sewa'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $app = $this->workflow->createApplication($request->user(), $validated);

        return redirect()->route('applications.show', $app)
            ->with('success', "Pengajuan {$app->application_no} berhasil dibuat dan masuk tahap Verifikasi Cabang.");
    }

    public function show(Request $request, TspApplication $application): View
    {
        $actor = $request->user();
        if (! $actor->isCentralRole() && $actor->branch_id !== $application->branch_id) {
            abort(403, 'Anda tidak berwenang melihat pengajuan cabang lain.');
        }

        $application->load(['branch', 'farmer', 'submitter', 'logs.actor', 'contract']);
        $canAct = $this->workflow->canActorAct($actor, $application);

        return view('application.show', compact('application', 'actor', 'canAct'));
    }

    public function print(Request $request, TspApplication $application): View
    {
        $actor = $request->user();
        if (! $actor->isCentralRole() && $actor->branch_id !== $application->branch_id) {
            abort(403, 'Anda tidak berwenang mencetak pengajuan cabang lain.');
        }

        $application->load(['branch', 'farmer', 'submitter', 'logs.actor', 'contract']);

        return view('application.print', compact('application', 'actor'));
    }

    public function action(Request $request, TspApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,revision,reject'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->workflow->processAction(
            $request->user(),
            $application,
            $validated['action'],
            $validated['notes'] ?? null
        );

        return redirect()->route('applications.show', $application)
            ->with('success', 'Status pengajuan TSP berhasil diperbarui.');
    }
}
