<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\AccountTypeController;
use App\Http\Controllers\Auth\ProfileSetupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/choose-account-type', [AccountTypeController::class, 'show'])->name('account.select');
    Route::post('/choose-account-type', [AccountTypeController::class, 'store'])->name('account.select.store');
});

Route::middleware(['auth', 'verified', 'account.type:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::view('/dashboard', 'employer.dashboard')->name('dashboard');
    });

Route::middleware(['auth', 'verified', 'account.type:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {
        Route::view('/dashboard', 'employee.dashboard')->name('dashboard');
    });

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/admin/control-center', 'admin.dashboard')->name('admin.control');
});

Route::middleware(['auth', 'verified', 'account.type:employee'])->group(function () {
    Route::get('/profile/setup', [ProfileSetupController::class, 'edit'])->name('profile.setup');
    Route::post('/profile/setup', [ProfileSetupController::class, 'store'])->name('profile.setup.store');
});

Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');

require __DIR__.'/settings.php';
