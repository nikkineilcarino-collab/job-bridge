<?php

namespace App\Livewire\Employer;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Support\Collection;
use Livewire\Component;

class JobApplicants extends Component
{
    public Collection $jobs;
    public ?int $jobId = null;
    public Collection $applicants;
    public ?Application $selectedApplication = null;

    public function mount(?int $job = null): void
    {
        $employer = auth()->user()->ensureEmployerAccount();

        $this->jobs = $employer->jobs()->withCount('applications')->latest()->get();
        $this->jobId = $job ?? $this->jobs->first()?->id;

        $this->loadApplicants();
    }

    public function updatedJobId(): void
    {
        $this->loadApplicants();
    }

    public function loadApplicants(): void
    {
        if (! $this->jobId) {
            $this->applicants = collect();

            return;
        }

        $job = Job::with(['applications.applicant.user', 'skills'])
            ->where('id', $this->jobId)
            ->where('employer_id', auth()->user()->employer->id ?? null)
            ->first();

        $this->applicants = $job?->applications ?? collect();
    }

    public function shortlist(int $applicationId): void
    {
        $application = Application::findOrFail($applicationId);
        // Using the existing "reviewed" status to represent shortlist to keep DB enums intact.
        $application->update(['status' => 'reviewed']);
        $this->dispatch('application-updated');
        $this->loadApplicants();
    }

    public function markHired(int $applicationId): void
    {
        $application = Application::findOrFail($applicationId);
        $application->update(['status' => 'hired']);
        $this->dispatch('application-updated');
        $this->loadApplicants();
    }

    public function markRejected(int $applicationId): void
    {
        $application = Application::findOrFail($applicationId);
        $application->update(['status' => 'rejected']);
        $this->dispatch('application-updated');
        $this->loadApplicants();
    }

    public function render()
    {
        return view('livewire.employer.job-applicants')
            ->layout('layouts.employer', ['title' => 'Applicants per job']);
    }
}
