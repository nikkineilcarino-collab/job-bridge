<?php

namespace App\Livewire\Employee;

use App\Models\Application;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class ApplicationsBoard extends Component
{
    public array $groups = [];
    public ?Application $selectedApplication = null;
    public bool $showDetails = false;

    public function mount(): void
    {
        $this->hydrateGroups();
    }

    #[On('application-created')]
    #[On('application-updated')]
    public function hydrateGroups(): void
    {
        $applicant = auth()->user()->applicantProfile()->firstOrCreate(['user_id' => auth()->id()]);

        $applications = $applicant->applications()
            ->with('job.employer.user')
            ->latest()
            ->get();

        // Order represents columns in the board; include shortlisted stage.
        $statuses = ['pending', 'reviewed', 'shortlisted', 'interview', 'offered', 'hired', 'rejected'];

        $this->groups = collect($statuses)
            ->mapWithKeys(fn ($status) => [$status => $applications->where('status', $status)->values()->all()])
            ->all();
    }

    public function viewDetails(int $applicationId): void
    {
        $applicant = auth()->user()->applicantProfile()->first();

        $this->selectedApplication = Application::with('job.employer.user', 'interviews')
            ->where('applicant_id', $applicant?->id)
            ->findOrFail($applicationId);

        $this->showDetails = true;
    }

    public function closeDetails(): void
    {
        $this->showDetails = false;
        $this->selectedApplication = null;
    }

    public function render()
    {
        return view('livewire.employee.applications-board')
            ->layout('layouts.employee', ['title' => 'My applications']);
    }
}
