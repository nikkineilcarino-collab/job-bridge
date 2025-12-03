<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\AccountTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\EmployerJobController;
use App\Http\Controllers\EmployerPageController;
use App\Http\Controllers\EmployeePageController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SavedJobController;
use App\Http\Controllers\SettingsPageController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::view('/features', 'pages.features')->name('features');
Route::get('/live-jobs', [JobController::class, 'publicIndex'])->name('jobs.live');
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
            Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
            Route::get('/jobs/{job}/apply', fn (\App\Models\Job $job) => redirect()->route('employee.jobs.show', $job))->name('jobs.apply.get');
            Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
            Route::get('/applications', [ApplicationController::class, 'index'])->name('applications');
            Route::get('/saved-jobs', [EmployeePageController::class, 'savedJobs'])->name('saved-jobs');
            Route::post('/saved-jobs/{job}', [SavedJobController::class, 'store'])->name('saved-jobs.store');
            Route::delete('/saved-jobs/{job}', [SavedJobController::class, 'destroy'])->name('saved-jobs.destroy');
            Route::get('/messages', [MessageController::class, 'indexEmployee'])->name('messages.index');
            Route::get('/messages/{application}', [MessageController::class, 'showEmployee'])->name('messages.show');
            Route::post('/messages/{application}', [MessageController::class, 'storeEmployee'])->name('messages.store');
            Route::get('/contracts', [EmployeePageController::class, 'contracts'])->name('contracts');
            Route::get('/profile', [EmployeePageController::class, 'profile'])->name('profile');
            Route::post('/profile', [EmployeePageController::class, 'updateProfile'])->name('profile.update');
            Route::get('/settings', [EmployeePageController::class, 'settings'])->name('settings');
            Route::post('/settings', [EmployeePageController::class, 'updateSettings'])->name('settings.update');
            Route::get('/earnings', [EmployeePageController::class, 'earnings'])->name('earnings');
        });
});

Route::middleware(['auth', 'verified', 'account.type:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::get('/dashboard', [EmployerPageController::class, 'dashboard'])->name('dashboard');
        Route::get('/post-job', [EmployerPageController::class, 'postJob'])->name('post-job');
        Route::post('/post-job', [EmployerJobController::class, 'store'])->name('jobs.store');
        Route::get('/manage-jobs', [EmployerPageController::class, 'manageJobs'])->name('manage-jobs');
        Route::get('/manage-jobs/{job}/edit', [EmployerJobController::class, 'edit'])->name('edit-job');
        Route::post('/manage-jobs/{job}/close', [EmployerJobController::class, 'close'])->name('jobs.close');
        Route::put('/manage-jobs/{job}', [EmployerJobController::class, 'update'])->name('jobs.update');
        Route::delete('/manage-jobs/{job}', [EmployerJobController::class, 'destroy'])->name('jobs.destroy');
        Route::get('/job-applicants', [EmployerPageController::class, 'jobApplicants'])->name('job-applicants');
        Route::patch('/job-applicants/{application}', [EmployerPageController::class, 'updateApplicationStatus'])->name('job-applicants.update');
        Route::get('/shortlist', [EmployerPageController::class, 'shortlist'])->name('shortlist');
        Route::get('/messages', [MessageController::class, 'indexEmployer'])->name('messages');
        Route::get('/messages/{application}', [MessageController::class, 'showEmployer'])->name('messages.show');
        Route::post('/messages/{application}', [MessageController::class, 'storeEmployer'])->name('messages.store');
        Route::get('/contracts', [EmployerPageController::class, 'contracts'])->name('contracts');
        Route::get('/profile', [EmployerPageController::class, 'profile'])->name('profile');
        Route::post('/profile', [EmployerPageController::class, 'updateProfile'])->name('profile.update');
        Route::get('/settings', [EmployerPageController::class, 'settings'])->name('settings');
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
Route::middleware(['auth', 'verified'])->post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');
