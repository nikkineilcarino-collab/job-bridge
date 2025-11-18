<?php

namespace App\Livewire\Employer;

use App\Models\Job;
use Livewire\Component;
use Livewire\WithPagination;

class ManageJobs extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updateStatus(int $jobId, string $status): void
    {
        $job = auth()->user()->employer?->jobs()->where('id', $jobId)->firstOrFail();
        $job->update(['status' => $status]);

        session()->flash('status', 'Job updated.');
    }

    public function render()
    {
        $employer = auth()->user()->ensureEmployerAccount();

        $jobs = $employer->jobs()
            ->withCount('applications')
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(8);

        return view('livewire.employer.manage-jobs', [
            'jobs' => $jobs,
        ])->layout('layouts.employer', ['title' => 'Manage job listings']);
    }
}
