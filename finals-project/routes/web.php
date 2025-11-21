<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\AccountTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SupportController;
use App\Livewire\Admin\AnalyticsOverview;
use App\Livewire\Admin\DisputesCenter;
use App\Livewire\Admin\EmployerVerification;
use App\Livewire\Admin\JobModeration;
use App\Livewire\Admin\OperationsDashboard as AdminOperationsDashboard;
use App\Livewire\Admin\UserManagement as AdminUserManagement;
use App\Livewire\Employee\AccountSettings;
use App\Livewire\Employee\ApplicationsBoard;
use App\Livewire\Employee\BrowseJobs;
use App\Livewire\Employee\ContractsEngagements;
use App\Livewire\Employee\DashboardOverview as EmployeeDashboardOverview;
use App\Livewire\Employee\MessagesInbox as EmployeeMessagesInbox;
use App\Livewire\Employee\ProfileResume;
use App\Livewire\Employee\SavedJobs;
use App\Livewire\Employer\CompanyProfile;
use App\Livewire\Employer\ContractsTalent;
use App\Livewire\Employer\DashboardOverview as EmployerDashboardOverview;
use App\Livewire\Employer\JobApplicants;
use App\Livewire\Employer\ManageJobs;
use App\Livewire\Employer\MessagesInbox as EmployerMessagesInbox;
use App\Livewire\Employer\PostJob;
use App\Livewire\Employer\ShortlistCandidates;
use App\Livewire\TalentDirectory;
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
Route::get('/talents', TalentDirectory::class)->name('talents');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/choose-account-type', [AccountTypeController::class, 'show'])->name('account.select');
    Route::post('/choose-account-type', [AccountTypeController::class, 'store'])->name('account.select.store');
});

Route::middleware(['auth', 'verified', 'account.type:employee'])->group(function () {
    Route::get('/dashboard', EmployeeDashboardOverview::class)->name('dashboard');

    Route::prefix('employee')
        ->name('employee.')
        ->group(function () {
            Route::get('/dashboard', EmployeeDashboardOverview::class)->name('dashboard');
            Route::get('/jobs', BrowseJobs::class)->name('jobs');
            Route::get('/applications', ApplicationsBoard::class)->name('applications');
            Route::get('/saved-jobs', SavedJobs::class)->name('saved-jobs');
            Route::get('/messages', EmployeeMessagesInbox::class)->name('messages');
            Route::get('/contracts', ContractsEngagements::class)->name('contracts');
            Route::get('/profile', ProfileResume::class)->name('profile');
            Route::get('/settings', AccountSettings::class)->name('settings');
        });
});

Route::middleware(['auth', 'verified', 'account.type:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::get('/dashboard', EmployerDashboardOverview::class)->name('dashboard');
        Route::get('/post-job', PostJob::class)->name('post-job');
        Route::get('/manage-jobs', ManageJobs::class)->name('manage-jobs');
        Route::get('/job-applicants/{job?}', JobApplicants::class)->name('job-applicants');
        Route::get('/shortlist', ShortlistCandidates::class)->name('shortlist');
        Route::get('/messages', EmployerMessagesInbox::class)->name('messages');
        Route::get('/contracts', ContractsTalent::class)->name('contracts');
        Route::get('/profile', CompanyProfile::class)->name('profile');
    });

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminOperationsDashboard::class)->name('dashboard');
        Route::get('/users', AdminUserManagement::class)->name('users');
        Route::get('/employers', EmployerVerification::class)->name('employers');
        Route::get('/jobs', JobModeration::class)->name('jobs');
        Route::get('/disputes', DisputesCenter::class)->name('disputes');
        Route::get('/analytics', AnalyticsOverview::class)->name('analytics');
    });

Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');

require __DIR__.'/settings.php';
