<?php

use App\Http\Controllers\Auth\ApiAuthController;
use App\Http\Controllers\Branch\BranchApiController;
use App\Http\Controllers\Farmer\FarmerApiController;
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
});
