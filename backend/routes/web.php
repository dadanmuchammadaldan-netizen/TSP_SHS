<?php

use App\Http\Controllers\Application\ApplicationController;
use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Branch\BranchController;
use App\Http\Controllers\Contract\ContractController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Delivery\DeliveryController;
use App\Http\Controllers\DpRequest\DpRequestController;
use App\Http\Controllers\Farmer\FarmerController;
use App\Http\Controllers\Monitoring\MonitoringController;
use App\Http\Controllers\QcInspection\QcInspectionController;
use App\Http\Controllers\Settlement\SettlementController;
use App\Http\Controllers\User\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('tsp.role:superadmin,no,scm,dirkom')->group(function () {
        Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
        Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
        Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');
    });

    Route::middleware('tsp.role:superadmin')->group(function () {
        Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
        Route::post('/users/assign', [UserRoleController::class, 'assign'])->name('users.assign');
        Route::put('/users/{user}', [UserRoleController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserRoleController::class, 'destroy'])->name('users.destroy');
    });

    Route::get('/farmers', [FarmerController::class, 'index'])->name('farmers.index');
    Route::middleware('tsp.role:superadmin,admin_cabang,kepala_cabang')->group(function () {
        Route::post('/farmers', [FarmerController::class, 'store'])->name('farmers.store');
        Route::put('/farmers/{farmer}', [FarmerController::class, 'update'])->name('farmers.update');
        Route::delete('/farmers/{farmer}', [FarmerController::class, 'destroy'])->name('farmers.destroy');
    });

    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::post('/applications', [ApplicationController::class, 'store'])
        ->middleware('tsp.role:superadmin,admin_cabang,kepala_cabang,staff_cabang')
        ->name('applications.store');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/action', [ApplicationController::class, 'action'])->name('applications.action');

    Route::get('/contracts', [ContractController::class, 'index'])->name('contracts.index');
    Route::post('/applications/{application}/contract', [ContractController::class, 'store'])
        ->middleware('tsp.role:superadmin,admin_cabang,kepala_cabang')
        ->name('contracts.store');

    Route::get('/monitorings', [MonitoringController::class, 'index'])->name('monitorings.index');
    Route::post('/monitorings', [MonitoringController::class, 'store'])
        ->middleware('tsp.role:superadmin,admin_cabang,kepala_cabang,staff_cabang')
        ->name('monitorings.store');

    Route::get('/dp-requests', [DpRequestController::class, 'index'])->name('dp-requests.index');
    Route::post('/dp-requests', [DpRequestController::class, 'store'])
        ->middleware('tsp.role:superadmin,admin_cabang,kepala_cabang')
        ->name('dp-requests.store');
    Route::get('/dp-requests/{dpRequest}', [DpRequestController::class, 'show'])->name('dp-requests.show');
    Route::post('/dp-requests/{dpRequest}/action', [DpRequestController::class, 'action'])->name('dp-requests.action');

    Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
    Route::post('/deliveries', [DeliveryController::class, 'store'])
        ->middleware('tsp.role:superadmin,admin_cabang,kepala_cabang,staff_cabang,qc')
        ->name('deliveries.store');

    Route::get('/qc-inspections', [QcInspectionController::class, 'index'])->name('qc-inspections.index');
    Route::post('/qc-inspections', [QcInspectionController::class, 'store'])
        ->middleware('tsp.role:superadmin,qc,admin_cabang,kepala_cabang')
        ->name('qc-inspections.store');

    Route::get('/settlements', [SettlementController::class, 'index'])->name('settlements.index');
    Route::post('/settlements', [SettlementController::class, 'store'])
        ->middleware('tsp.role:superadmin,admin_cabang,kepala_cabang,keuangan')
        ->name('settlements.store');
    Route::get('/settlements/{settlement}', [SettlementController::class, 'show'])->name('settlements.show');
    Route::post('/settlements/{settlement}/action', [SettlementController::class, 'action'])->name('settlements.action');
});
