<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');

require __DIR__.'/settings.php';
