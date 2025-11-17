<?php

namespace App\Livewire\Employer;

use App\Models\Application;
use Livewire\Component;

class ShortlistCandidates extends Component
{
    public array $groups = [];

    public function mount(): void
    {
        $this->loadGroups();
    }

    public function loadGroups(): void
    {
        $employerId = auth()->user()->employer?->id;

        $applications = Application::with('applicant.user', 'job')
            ->where('status', 'reviewed')
            ->whereHas('job', fn ($q) => $q->where('employer_id', $employerId))
            ->get()
            ->groupBy(fn ($application) => $application->job?->title ?? 'Untitled role');

        $this->groups = $applications->map(fn ($group) => $group->values()->all())->all();
    }

    public function moveToInterview(int $applicationId): void
    {
        Application::where('id', $applicationId)->update(['status' => 'interview']);
        $this->loadGroups();
    }

    public function remove(int $applicationId): void
    {
        Application::where('id', $applicationId)->update(['status' => 'pending']);
        $this->loadGroups();
    }

    public function render()
    {
        return view('livewire.employer.shortlist-candidates')
            ->layout('layouts.employer', ['title' => 'Shortlist candidates']);
    }
}
