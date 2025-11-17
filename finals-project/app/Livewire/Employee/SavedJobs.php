<?php

namespace App\Livewire\Employee;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class SavedJobs extends Component
{
    public Collection $savedJobs;
    public bool $showApplyModal = false;
    public ?int $selectedJobId = null;
    public string $coverLetter = '';

    public function mount(): void
    {
        $this->refreshSavedJobs();
    }

    #[On('saved-jobs-updated')]
    public function refreshSavedJobs(): void
    {
        $ids = collect(auth()->user()->preferences['saved_jobs'] ?? []);
        $this->savedJobs = Job::with('employer.user')
            ->whereIn('id', $ids)
            ->get();
    }

    public function remove(int $jobId): void
    {
        $user = auth()->user();
        $preferences = $user->preferences ?? [];
        $saved = collect($preferences['saved_jobs'] ?? []);

        $user->preferences = array_merge($preferences, [
            'saved_jobs' => $saved->reject(fn ($id) => (int) $id === $jobId)->values()->all(),
        ]);
        $user->save();

        $this->refreshSavedJobs();
        $this->dispatch('saved-jobs-updated');
    }

    public function openApplyModal(int $jobId): void
    {
        $this->selectedJobId = $jobId;
        $this->coverLetter = '';
        $this->showApplyModal = true;
    }

    public function apply(): void
    {
        $this->validate([
            'selectedJobId' => ['required', 'exists:jobs,id'],
            'coverLetter' => ['nullable', 'string', 'max:1200'],
        ]);

        $job = Job::findOrFail($this->selectedJobId);
        $user = auth()->user();
        $applicant = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        Application::updateOrCreate(
            ['job_id' => $job->id, 'applicant_id' => $applicant->id],
            ['status' => 'pending', 'apply_date' => now(), 'cover_letter' => $this->coverLetter]
        );

        $this->dispatch('application-created');

        $this->showApplyModal = false;
        $this->selectedJobId = null;
        $this->coverLetter = '';
    }

    public function render()
    {
        return view('livewire.employee.saved-jobs')
            ->layout('layouts.employee', ['title' => 'Saved jobs']);
    }
}
