<?php

namespace App\Livewire\Employer;

use App\Models\Application;
use App\Models\Conversation;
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
        $employerId = auth()->user()->ensureEmployerAccount()->id;

        $applications = Application::with('applicant.user', 'job')
            ->where('status', 'reviewed')
            ->whereHas('job', fn ($q) => $q->where('employer_id', $employerId))
            ->get()
            ->groupBy(fn ($application) => $application->job?->title ?? 'Untitled role');

        $this->groups = $applications->map(fn ($group) => $group->values()->all())->all();
    }

    public function moveToInterview(int $applicationId): void
    {
        $application = Application::with(['job.employer', 'applicant.user'])->findOrFail($applicationId);

        if (! $this->ownsApplication($application)) {
            return;
        }

        $application->update(['status' => 'interview']);

        $this->createConversationIfMissing(
            $application,
            "Hi {$application->applicant?->user?->name}, we've moved you to the interview stage for {$application->job?->title}."
        );

        $this->loadGroups();
    }

    public function remove(int $applicationId): void
    {
        $application = Application::with('job')->findOrFail($applicationId);

        if (! $this->ownsApplication($application)) {
            return;
        }

        $application->update(['status' => 'pending']);
        $this->loadGroups();
    }

    protected function ownsApplication(Application $application): bool
    {
        $employerId = auth()->user()->ensureEmployerAccount()->id;

        return (int) $application->job?->employer_id === $employerId;
    }

    protected function createConversationIfMissing(Application $application, string $initialMessage): void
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

        if ($conversation->wasRecentlyCreated || $conversation->messages()->doesntExist()) {
            $conversation->messages()->create([
                'user_id' => auth()->id(),
                'body' => $initialMessage,
            ]);
        }

        $conversation->update(['last_message_at' => now()]);
        $this->dispatch('conversation-updated');
    }

    public function render()
    {
        return view('livewire.employer.shortlist-candidates')
            ->layout('layouts.employer', ['title' => 'Shortlist candidates']);
    }
}
