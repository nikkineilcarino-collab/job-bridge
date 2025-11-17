<?php

namespace App\Livewire\Employee;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class BrowseJobs extends Component
{
    use WithPagination;

    public string $keyword = '';
    public string $location = '';
    public string $employmentType = '';

    public ?int $selectedJobId = null;
    public bool $showApplyModal = false;
    public string $coverLetter = '';

    protected $queryString = [
        'keyword' => ['except' => ''],
        'location' => ['except' => ''],
        'employmentType' => ['except' => ''],
    ];

    public function updatingKeyword(): void
    {
        $this->resetPage();
    }

    public function updatingLocation(): void
    {
        $this->resetPage();
    }

    public function updatingEmploymentType(): void
    {
        $this->resetPage();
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
            'selectedJobId' => ['required', 'integer', 'exists:jobs,id'],
            'coverLetter' => ['nullable', 'string', 'max:1200'],
        ]);

        $job = Job::findOrFail($this->selectedJobId);
        $user = auth()->user();
        $applicant = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        $application = Application::firstOrNew([
            'job_id' => $job->id,
            'applicant_id' => $applicant->id,
        ]);

        $application->fill([
            'status' => $application->exists ? $application->status : 'pending',
            'apply_date' => now(),
            'cover_letter' => $this->coverLetter,
        ])->save();

        $this->dispatch('application-created');

        $this->showApplyModal = false;
        $this->selectedJobId = null;
        $this->coverLetter = '';

        session()->flash('status', 'Application submitted successfully!');
    }

    #[On('saved-jobs-updated')]
    public function refreshSavedJobs(): void
    {
        // Trigger re-render
    }

    public function toggleSaved(int $jobId): void
    {
        $user = auth()->user();
        $preferences = $user->preferences ?? [];
        $savedJobs = collect($preferences['saved_jobs'] ?? []);

        if ($savedJobs->contains($jobId)) {
            $savedJobs = $savedJobs->reject(fn ($id) => (int) $id === $jobId)->values();
        } else {
            $savedJobs->push($jobId);
        }

        $user->preferences = array_merge($preferences, ['saved_jobs' => $savedJobs->all()]);
        $user->save();

        $this->dispatch('saved-jobs-updated');
    }

    public function getSavedJobIdsProperty(): Collection
    {
        return collect(auth()->user()->preferences['saved_jobs'] ?? []);
    }

    public function render(): View
    {
        $jobs = Job::with('employer.user')
            ->where('status', 'open')
            ->search([
                'keyword' => $this->keyword,
                'location' => $this->location,
                'employment_type' => $this->employmentType,
            ])
            ->latest()
            ->paginate(6);

        return view('livewire.employee.browse-jobs', [
            'jobs' => $jobs,
            'savedJobIds' => $this->savedJobIds,
        ])->layout('layouts.employee', ['title' => 'Browse jobs']);
    }
}
