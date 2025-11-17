<?php

namespace App\Livewire\Employer;

use Livewire\Component;

class PostJob extends Component
{
    /**
     * Allowed values are constrained here so validation rules and UI stay in sync.
     */
    private const EMPLOYMENT_TYPES = ['full_time', 'part_time', 'contract'];
    private const WORK_SETUPS = ['onsite', 'remote', 'hybrid'];

    public string $title = '';
    public string $description = '';
    public string $requirements = '';
    public string $location = '';
    public string $salaryRange = '';
    public string $employmentType = 'full_time';
    public string $workSetup = 'onsite';

    public function submit()
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:120'],
            'salaryRange' => ['nullable', 'string', 'max:120'],
            'employmentType' => ['required', 'in:'.implode(',', self::EMPLOYMENT_TYPES)],
            'workSetup' => ['required', 'in:'.implode(',', self::WORK_SETUPS)],
        ]);

        $employer = auth()->user()->ensureEmployerAccount();

        $employer->jobs()->create([
            'title' => $data['title'],
            'description' => $data['description'],
            'requirements' => $data['requirements'],
            'location' => $data['location'],
            'salary_range' => $data['salaryRange'],
            'employment_type' => $data['employmentType'],
            'work_setup' => $data['workSetup'],
            'status' => 'open',
            'posted_date' => now(),
        ]);

        session()->flash('status', 'Job posted successfully!');

        $this->dispatch('job-created');

        return redirect()->route('employer.manage-jobs');
    }

    public function render()
    {
        return view('livewire.employer.post-job')
            ->layout('layouts.employer', ['title' => 'Post a job']);
    }
}
