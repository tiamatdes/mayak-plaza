<?php

use App\Http\Controllers\BookingPageController;
use App\Http\Controllers\ContractPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyPageController;
use App\Http\Controllers\TenantPageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/tenants', [TenantPageController::class, 'index'])->name('tenants.index');
    Route::get('/tenants/{tenant}', [TenantPageController::class, 'show'])->name('tenants.show');

    Route::get('/contracts', [ContractPageController::class, 'index'])->name('contracts.index');

    Route::get('/bookings', [BookingPageController::class, 'index'])->name('bookings.index');

    Route::get('/payments', [PaymentPageController::class, 'index'])->name('payments.index');

    Route::get('/properties', [PropertyPageController::class, 'index'])->name('properties.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
