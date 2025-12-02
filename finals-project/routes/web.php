<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\AccountTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\EmployerPageController;
use App\Http\Controllers\EmployeePageController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SettingsPageController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::view('/features', 'pages.features')->name('features');
Route::view('/live-jobs', 'live-jobs')->name('jobs.live');
Route::view('/skill-graph', 'pages.skill-graph')->name('skills.graph');
Route::prefix('support')->name('support.')->group(function () {
    Route::get('/qa', [SupportController::class, 'qa'])->name('qa');
    Route::get('/help', [SupportController::class, 'help'])->name('help');
    Route::get('/contact', [SupportController::class, 'contact'])->name('contact');
    Route::get('/report', [SupportController::class, 'report'])->name('report');
    Route::post('/send', [SupportController::class, 'send'])->name('send');
});
Route::get('/talents', [ApplicantController::class, 'index'])->name('talents');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/choose-account-type', [AccountTypeController::class, 'show'])->name('account.select');
    Route::post('/choose-account-type', [AccountTypeController::class, 'store'])->name('account.select.store');
});

Route::middleware(['auth', 'verified', 'account.type:employee'])->group(function () {
    Route::get('/dashboard', [EmployeePageController::class, 'dashboard'])->name('dashboard');

    Route::prefix('employee')
        ->name('employee.')
        ->group(function () {
            Route::get('/dashboard', [EmployeePageController::class, 'dashboard'])->name('dashboard');
            Route::get('/jobs', [JobController::class, 'index'])->name('jobs');
            Route::get('/applications', [ApplicationController::class, 'index'])->name('applications');
            Route::get('/saved-jobs', [EmployeePageController::class, 'savedJobs'])->name('saved-jobs');
            Route::get('/messages', [EmployeePageController::class, 'messages'])->name('messages');
            Route::get('/contracts', [EmployeePageController::class, 'contracts'])->name('contracts');
            Route::get('/profile', [EmployeePageController::class, 'profile'])->name('profile');
            Route::get('/settings', [EmployeePageController::class, 'settings'])->name('settings');
        });
});

Route::middleware(['auth', 'verified', 'account.type:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::get('/dashboard', [EmployerPageController::class, 'dashboard'])->name('dashboard');
        Route::get('/post-job', [EmployerPageController::class, 'postJob'])->name('post-job');
        Route::get('/manage-jobs', [EmployerPageController::class, 'manageJobs'])->name('manage-jobs');
        Route::get('/job-applicants', [EmployerPageController::class, 'jobApplicants'])->name('job-applicants');
        Route::get('/shortlist', [EmployerPageController::class, 'shortlist'])->name('shortlist');
        Route::get('/messages', [EmployerPageController::class, 'messages'])->name('messages');
        Route::get('/contracts', [EmployerPageController::class, 'contracts'])->name('contracts');
        Route::get('/profile', [EmployerPageController::class, 'profile'])->name('profile');
    });

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [ApplicantController::class, 'index'])->name('users'); // TODO: replace with dedicated user management controller
        Route::get('/employers', [EmployerController::class, 'index'])->name('employers');
        Route::get('/jobs', [JobController::class, 'index'])->name('jobs');
        Route::get('/disputes', [DisputeController::class, 'index'])->name('disputes');
        Route::get('/analytics', [DashboardController::class, 'index'])->name('analytics'); // TODO: show analytics-specific view
    });

Route::middleware('auth')
    ->prefix('settings')
    ->name('settings.')
    ->group(function () {
        Route::get('/profile', [SettingsPageController::class, 'profile'])->name('profile');
        Route::get('/password', [SettingsPageController::class, 'password'])->name('password');
    });

Route::middleware(['auth', 'verified', 'account.type:employer'])->post('/jobs', [JobController::class, 'store'])->name('jobs.store');
Route::middleware(['auth', 'verified', 'account.type:employee'])->post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::middleware(['auth', 'verified'])->post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');
