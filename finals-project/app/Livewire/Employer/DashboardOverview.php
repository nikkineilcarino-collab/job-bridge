<?php

namespace App\Livewire\Employer;

use App\Models\Application;
use App\Models\Contract;
use App\Models\Interview;
use App\Models\Job;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class DashboardOverview extends Component
{
    public array $stats = [];
    public Collection $recentApplicants;
    public Collection $jobsNeedingAttention;

    public function mount(): void
    {
        $this->hydrateData();
    }

    #[On('application-updated')]
    #[On('interview-updated')]
    #[On('contract-updated')]
    public function hydrateData(): void
    {
        $employer = auth()->user()->ensureEmployerAccount();

        $jobs = $employer->jobs()->withCount('applications')->get();
        $openStatuses = [Job::STATUS_OPEN, Job::STATUS_PUBLISHED, Job::STATUS_ACTIVE];

        $this->stats = [
            'Open jobs' => $jobs->whereIn('status', $openStatuses)->count(),
            'Total applicants' => Application::whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))->count(),
            'Interviews this week' => Interview::whereBetween('scheduled_time', [now()->startOfWeek(), now()->endOfWeek()])
                ->whereHas('application.job', fn ($q) => $q->where('employer_id', $employer->id))
                ->count(),
            'Active contracts' => Contract::where('employer_id', $employer->id)
                ->where('status', 'active')
                ->count(),
        ];

        $this->recentApplicants = Application::with('applicant.user', 'job')
            ->whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))
            ->latest('updated_at')
            ->take(6)
            ->get();

        $this->jobsNeedingAttention = $jobs
            ->filter(fn ($job) => $job->applications_count === 0 || ($job->status === Job::STATUS_OPEN && optional($job->posted_date)->lt(now()->subDays(14))))
            ->values();
    }

    public function render()
    {
        return view('livewire.employer.dashboard-overview')
            ->layout('layouts.employer', ['title' => 'Employer dashboard']);
    }
}
