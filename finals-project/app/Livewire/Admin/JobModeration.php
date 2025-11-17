<?php

namespace App\Livewire\Admin;

use App\Models\Job;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class JobModeration extends Component
{
    use WithPagination;

    public string $filter = 'active';
    public ?Job $selectedJob = null;
    public bool $showModal = false;

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function openJob(int $jobId): void
    {
        $this->selectedJob = Job::with('employer.user')->findOrFail($jobId);
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->reset(['showModal', 'selectedJob']);
    }

    public function approveJob(int $jobId): void
    {
        $job = Job::findOrFail($jobId);
        $metadata = $job->metadata ?? [];
        unset($metadata['flagged']);
        $job->update([
            'status' => 'open',
            'metadata' => $metadata,
        ]);
    }

    public function rejectJob(int $jobId): void
    {
        $job = Job::findOrFail($jobId);
        $job->update(['status' => 'closed']);
    }

    public function unpublishJob(int $jobId): void
    {
        $job = Job::findOrFail($jobId);
        $job->update(['status' => 'paused']);
    }

    public function render()
    {
        $jobs = Job::with('employer.user')
            ->when($this->filter === 'flagged', fn ($q) => $q->where('metadata->flagged', true))
            ->when($this->filter !== 'flagged', fn ($q) => $q->where('status', $this->filter))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.job-moderation', [
            'jobs' => $jobs,
        ])->layout('layouts.admin', ['title' => 'Job Moderation']);
    }
}
