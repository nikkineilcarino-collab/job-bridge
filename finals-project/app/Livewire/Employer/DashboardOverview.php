<?php

namespace App\Livewire\Employer;

use App\Models\Application;
use App\Models\Interview;
use Illuminate\Support\Collection;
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

    public function hydrateData(): void
    {
        $employer = auth()->user()->ensureEmployerAccount();

        $jobs = $employer->jobs()->withCount('applications')->get();

        $this->stats = [
            'Open jobs' => $jobs->where('status', 'open')->count(),
            'Total applicants' => Application::whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))->count(),
            'Interviews this week' => Interview::whereBetween('scheduled_time', [now()->startOfWeek(), now()->endOfWeek()])
                ->whereHas('application.job', fn ($q) => $q->where('employer_id', $employer->id))
                ->count(),
            'Active contracts' => 4,
        ];

        $this->recentApplicants = Application::with('applicant.user', 'job')
            ->whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))
            ->latest()
            ->take(6)
            ->get();

        $this->jobsNeedingAttention = $jobs
            ->filter(fn ($job) => $job->applications_count === 0 || ($job->status === 'open' && optional($job->posted_date)->lt(now()->subDays(14))))
            ->values();
    }

    public function render()
    {
        return view('livewire.employer.dashboard-overview')
            ->layout('layouts.employer', ['title' => 'Employer dashboard']);
    }
}
