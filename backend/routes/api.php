<?php

use App\Http\Controllers\Application\ApplicationApiController;
use App\Http\Controllers\Auth\ApiAuthController;
use App\Http\Controllers\Branch\BranchApiController;
use App\Http\Controllers\Contract\ContractApiController;
use App\Http\Controllers\Delivery\DeliveryApiController;
use App\Http\Controllers\DpRequest\DpRequestApiController;
use App\Http\Controllers\Farmer\FarmerApiController;
use App\Http\Controllers\Monitoring\MonitoringApiController;
use App\Http\Controllers\Notification\NotificationApiController;
use App\Http\Controllers\QcInspection\QcInspectionApiController;
use App\Http\Controllers\Settlement\SettlementApiController;
use Illuminate\Support\Facades\Route;

// Prefix otomatis dari bootstrap/app.php: /api/tsp_v1/...
Route::prefix('auth')->group(function () {
    Route::post('/login-internal', [ApiAuthController::class, 'loginInternal']);
    Route::post('/login-petani', [ApiAuthController::class, 'loginPetani']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/me', [ApiAuthController::class, 'me']);
        Route::post('/logout', [ApiAuthController::class, 'logout']);
    });

    Route::get('/branches', [BranchApiController::class, 'index']);
    Route::get('/farmers', [FarmerApiController::class, 'index']);
    Route::post('/farmers', [FarmerApiController::class, 'store']);

    Route::get('/applications', [ApplicationApiController::class, 'index']);
    Route::post('/applications', [ApplicationApiController::class, 'store']);
    Route::get('/applications/{application}', [ApplicationApiController::class, 'show']);
    Route::post('/applications/{application}/action', [ApplicationApiController::class, 'action']);

    Route::get('/contracts', [ContractApiController::class, 'index']);

    Route::get('/monitorings', [MonitoringApiController::class, 'index']);
    Route::post('/monitorings', [MonitoringApiController::class, 'store']);

    Route::get('/dp-requests', [DpRequestApiController::class, 'index']);
    Route::post('/dp-requests', [DpRequestApiController::class, 'store']);
    Route::post('/dp-requests/{dpRequest}/action', [DpRequestApiController::class, 'action']);

    Route::get('/deliveries', [DeliveryApiController::class, 'index']);
    Route::post('/deliveries', [DeliveryApiController::class, 'store']);

    Route::get('/qc-inspections', [QcInspectionApiController::class, 'index']);
    Route::post('/qc-inspections', [QcInspectionApiController::class, 'store']);

    Route::get('/settlements', [SettlementApiController::class, 'index']);
    Route::post('/settlements', [SettlementApiController::class, 'store']);
    Route::post('/settlements/{settlement}/action', [SettlementApiController::class, 'action']);

    Route::get('/notifications', [NotificationApiController::class, 'index']);
});
