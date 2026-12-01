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
use App\Http\Controllers\Notification\NotificationController;
use App\Http\Controllers\QcInspection\QcInspectionController;
use App\Http\Controllers\Settlement\SettlementController;
use App\Http\Controllers\Setting\SettingController;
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

    Route::get('/branches', [BranchController::class, 'index'])->middleware('tsp.perm:branches,view')->name('branches.index');
    Route::post('/branches', [BranchController::class, 'store'])->middleware('tsp.perm:branches,create')->name('branches.store');
    Route::put('/branches/{branch}', [BranchController::class, 'update'])->middleware('tsp.perm:branches,update')->name('branches.update');
    Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->middleware('tsp.perm:branches,delete')->name('branches.destroy');

    Route::get('/users', [UserRoleController::class, 'index'])->middleware('tsp.perm:users,view')->name('users.index');
    Route::get('/users/search-hcm', [UserRoleController::class, 'searchHcm'])->middleware('tsp.perm:users,create')->name('users.search-hcm');
    Route::post('/users/assign', [UserRoleController::class, 'assign'])->middleware('tsp.perm:users,create')->name('users.assign');
    Route::put('/users/{user}', [UserRoleController::class, 'update'])->middleware('tsp.perm:users,update')->name('users.update');
    Route::get('/users/{user}/permissions', [UserRoleController::class, 'permissions'])->middleware('tsp.perm:users,update')->name('users.permissions');
    Route::put('/users/{user}/permissions', [UserRoleController::class, 'updatePermissions'])->middleware('tsp.perm:users,update')->name('users.permissions.update');
    Route::delete('/users/{user}', [UserRoleController::class, 'destroy'])->middleware('tsp.perm:users,delete')->name('users.destroy');

    Route::get('/farmers', [FarmerController::class, 'index'])->middleware('tsp.perm:farmers,view')->name('farmers.index');
    Route::get('/farmers/{farmer}/json', [FarmerController::class, 'showJson'])->middleware('tsp.perm:farmers,update')->name('farmers.json');
    Route::post('/farmers', [FarmerController::class, 'store'])->middleware('tsp.perm:farmers,create')->name('farmers.store');
    Route::put('/farmers/{farmer}', [FarmerController::class, 'update'])->middleware('tsp.perm:farmers,update')->name('farmers.update');
    Route::delete('/farmers/{farmer}', [FarmerController::class, 'destroy'])->middleware('tsp.perm:farmers,delete')->name('farmers.destroy');

    Route::get('/applications', [ApplicationController::class, 'index'])->middleware('tsp.perm:applications,view')->name('applications.index');
    Route::get('/applications/create', [ApplicationController::class, 'create'])->middleware('tsp.perm:applications,create')->name('applications.create');
    Route::post('/applications', [ApplicationController::class, 'store'])->middleware('tsp.perm:applications,create')->name('applications.store');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->middleware('tsp.perm:applications,view')->name('applications.show');
    Route::get('/applications/{application}/print', [ApplicationController::class, 'print'])->middleware('tsp.perm:applications,view')->name('applications.print');
    Route::post('/applications/{application}/action', [ApplicationController::class, 'action'])->middleware('tsp.perm:applications,approve')->name('applications.action');

    Route::get('/contracts', [ContractController::class, 'index'])->middleware('tsp.perm:contracts,view')->name('contracts.index');
    Route::post('/applications/{application}/contract', [ContractController::class, 'store'])->middleware('tsp.perm:contracts,create')->name('contracts.store');

    Route::get('/monitorings', [MonitoringController::class, 'index'])->middleware('tsp.perm:monitorings,view')->name('monitorings.index');
    Route::post('/monitorings', [MonitoringController::class, 'store'])->middleware('tsp.perm:monitorings,create')->name('monitorings.store');

    Route::get('/dp-requests', [DpRequestController::class, 'index'])->middleware('tsp.perm:dp_requests,view')->name('dp-requests.index');
    Route::post('/dp-requests', [DpRequestController::class, 'store'])->middleware('tsp.perm:dp_requests,create')->name('dp-requests.store');
    Route::get('/dp-requests/{dpRequest}', [DpRequestController::class, 'show'])->middleware('tsp.perm:dp_requests,view')->name('dp-requests.show');
    Route::post('/dp-requests/{dpRequest}/action', [DpRequestController::class, 'action'])->middleware('tsp.perm:dp_requests,approve')->name('dp-requests.action');

    Route::get('/deliveries', [DeliveryController::class, 'index'])->middleware('tsp.perm:deliveries,view')->name('deliveries.index');
    Route::post('/deliveries', [DeliveryController::class, 'store'])->middleware('tsp.perm:deliveries,create')->name('deliveries.store');

    Route::get('/qc-inspections', [QcInspectionController::class, 'index'])->middleware('tsp.perm:qc_inspections,view')->name('qc-inspections.index');
    Route::post('/qc-inspections', [QcInspectionController::class, 'store'])->middleware('tsp.perm:qc_inspections,create')->name('qc-inspections.store');

    Route::get('/settlements', [SettlementController::class, 'index'])->middleware('tsp.perm:settlements,view')->name('settlements.index');
    Route::post('/settlements', [SettlementController::class, 'store'])->middleware('tsp.perm:settlements,create')->name('settlements.store');
    Route::get('/settlements/{settlement}', [SettlementController::class, 'show'])->middleware('tsp.perm:settlements,view')->name('settlements.show');
    Route::post('/settlements/{settlement}/action', [SettlementController::class, 'action'])->middleware('tsp.perm:settlements,approve')->name('settlements.action');

    Route::get('/notifications/summary', [NotificationController::class, 'summary'])->name('notifications.summary');

    Route::middleware('tsp.role:superadmin')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
