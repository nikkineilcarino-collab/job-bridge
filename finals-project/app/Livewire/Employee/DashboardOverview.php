<?php

namespace App\Livewire\Employee;

use App\Models\Interview;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class DashboardOverview extends Component
{
    public array $stats = [];

    /** @var \Illuminate\Support\Collection<int, \App\Models\Application> */
    public Collection $recentApplications;

    public ?Interview $nextInterview = null;
    private array $activeStatuses = ['pending', 'reviewed', 'interview'];

    public function mount(): void
    {
        $this->hydrateData();
    }

    #[On('application-created')]
    #[On('application-updated')]
    #[On('interview-updated')]
    public function hydrateData(): void
    {
        $user = auth()->user();
        $applicant = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        $applications = $applicant->applications()
            ->with('job.employer.user')
            ->latest('updated_at')
            ->get();

        $this->stats = [
            'Active applications' => $applications->whereIn('status', $this->activeStatuses)->count(),
            'Interviews scheduled' => Interview::whereHas('application', fn ($q) => $q->where('applicant_id', $applicant->id))
                ->where('scheduled_time', '>=', now())
                ->count(),
            'Offers received' => $applications->where('status', 'offered')->count(),
            'Saved jobs' => count($user->preferences['saved_jobs'] ?? []),
        ];

        $this->recentApplications = $applications->take(5);

        $this->nextInterview = Interview::with('application.job.employer.user')
            ->whereHas('application', fn ($q) => $q->where('applicant_id', $applicant->id))
            ->where('scheduled_time', '>=', now())
            ->orderBy('scheduled_time')
            ->first();
    }

    public function render()
    {
        return view('livewire.employee.dashboard-overview')
            ->layout('layouts.employee', ['title' => 'Employee Dashboard']);
    }
}
