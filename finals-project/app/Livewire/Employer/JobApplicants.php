<?php

namespace App\Livewire\Employer;

use App\Models\Application;
use App\Models\Contract;
use App\Models\Conversation;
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

        $this->jobs = $this->fetchEmployerJobs($employer->id);
        $this->setInitialJobId($job);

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

        $employerId = auth()->user()->ensureEmployerAccount()->id;

        $job = Job::with([
            'applications' => fn ($q) => $q->latest('updated_at'),
            'applications.applicant.user',
        ])
            ->where('employer_id', $employerId)
            ->find($this->jobId);

        if (! $job) {
            $this->jobId = null;
            $this->applicants = collect();

            return;
        }

        $this->applicants = $job->applications;
    }

    public function shortlist(int $applicationId): void
    {
        $application = Application::with(['job', 'applicant.user'])
            ->findOrFail($applicationId);

        if (! $this->ownsApplication($application)) {
            return;
        }

        $application->update(['status' => 'reviewed']);
        $this->ensureConversation($application, "You've been shortlisted for {$application->job?->title}!");
        $this->dispatch('application-updated');
        $this->dispatch('conversation-updated');
        $this->loadApplicants();
    }

    public function markHired(int $applicationId): void
    {
        $application = Application::with(['job.employer', 'applicant'])
            ->findOrFail($applicationId);

        if (! $this->ownsApplication($application)) {
            return;
        }

        $application->update(['status' => 'hired']);

        Contract::updateOrCreate(
            ['application_id' => $application->id],
            [
                'job_id' => $application->job_id,
                'employer_id' => $application->job?->employer_id,
                'applicant_id' => $application->applicant_id,
                'role_title' => $application->job?->title,
                'company_name' => $application->job?->employer?->company_name,
                'status' => 'active',
                'start_date' => now(),
                'rate' => $application->job?->salary_range,
                'rate_type' => 'custom',
            ]
        );

        $this->dispatch('application-updated');
        $this->dispatch('contract-updated');
        $this->loadApplicants();
    }

    public function markRejected(int $applicationId): void
    {
        $application = Application::with('job')->findOrFail($applicationId);

        if (! $this->ownsApplication($application)) {
            return;
        }

        $application->update(['status' => 'rejected']);

        Contract::where('application_id', $application->id)
            ->update([
                'status' => 'ended',
                'end_date' => now(),
            ]);

        $this->dispatch('application-updated');
        $this->dispatch('contract-updated');
        $this->loadApplicants();
    }

    protected function ownsApplication(Application $application): bool
    {
        $employerId = auth()->user()->ensureEmployerAccount()->id;

        return (int) $application->job?->employer_id === $employerId;
    }

    protected function ensureConversation(Application $application, ?string $initialMessage = null): void
    {
        if (! $application->job || ! $application->applicant) {
            return;
        }

        $conversation = Conversation::firstOrCreate(
            [
                'job_id' => $application->job_id,
                'employer_id' => $application->job->employer_id,
                'applicant_id' => $application->applicant_id,
            ],
            [
                'application_id' => $application->id,
                'subject' => $application->job->title ? "Conversation about {$application->job->title}" : null,
                'last_message_at' => now(),
            ]
        );

        if ($initialMessage && ($conversation->wasRecentlyCreated || $conversation->messages()->doesntExist())) {
            $conversation->messages()->create([
                'user_id' => auth()->id(),
                'body' => $initialMessage,
            ]);
        }

        $conversation->update(['last_message_at' => now()]);
    }

    protected function fetchEmployerJobs(int $employerId): Collection
    {
        return Job::withCount('applications')
            ->where('employer_id', $employerId)
            ->latest('posted_date')
            ->latest()
            ->get();
    }

    protected function setInitialJobId(?int $jobId): void
    {
        if ($jobId && $this->jobs->contains('id', $jobId)) {
            $this->jobId = $jobId;

            return;
        }

        $defaultJob = $this->jobs->firstWhere('applications_count', '>', 0)
            ?? $this->jobs->first();

        $this->jobId = $defaultJob?->id;
    }

    public function render()
    {
        return view('livewire.employer.job-applicants')
            ->layout('layouts.employer', ['title' => 'Applicants per job']);
    }
}
