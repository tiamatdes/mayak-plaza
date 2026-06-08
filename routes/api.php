<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ContractController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\TenantController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/user', [AuthController::class, 'user'])->name('user');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::apiResource('tenants', TenantController::class);
        Route::apiResource('properties', PropertyController::class);
        Route::get('contracts/{contract}/pdf', [ContractController::class, 'pdf'])->name('contracts.pdf');
        Route::apiResource('contracts', ContractController::class);
        Route::apiResource('bookings', BookingController::class);
        Route::get('payments/reports/summary', [PaymentController::class, 'reports'])->name('payments.reports');
        Route::apiResource('payments', PaymentController::class);
    });
});
