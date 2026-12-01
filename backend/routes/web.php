<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Branch\BranchController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Farmer\FarmerController;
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
    });

    Route::middleware('tsp.role:superadmin')->group(function () {
        Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
        Route::post('/users/assign', [UserRoleController::class, 'assign'])->name('users.assign');
    });

    Route::get('/farmers', [FarmerController::class, 'index'])->name('farmers.index');
    Route::post('/farmers', [FarmerController::class, 'store'])
        ->middleware('tsp.role:superadmin,admin_cabang,kepala_cabang')
        ->name('farmers.store');
});
