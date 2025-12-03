<?php

namespace App\Livewire;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class LiveJobsList extends Component
{
    use WithPagination;

    public string $keyword = '';
    public string $location = '';
    public string $type = '';
    public string $mode = '';
    public ?string $statusMessage = null;

    protected $queryString = [
        'keyword' => ['except' => ''],
        'location' => ['except' => ''],
        'type' => ['except' => ''],
        'mode' => ['except' => ''],
    ];

    protected $listeners = ['job-created' => '$refresh'];

    public function mount(): void
    {
        $this->statusMessage = session('live-jobs-message');
    }

    public function updatingKeyword(): void
    {
        $this->resetPage();
    }

    public function updatingLocation(): void
    {
        $this->resetPage();
    }

    public function updatingType(): void
    {
        $this->resetPage();
    }

    public function updatingMode(): void
    {
        $this->resetPage();
    }

    public function apply(int $jobId)
    {
        if (! auth()->check()) {
            session()->put('url.intended', route('jobs.live', ['apply' => $jobId]));

            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->isEmployer()) {
            return;
        }

        $applicant = $user->ensureApplicantProfile();

        $job = Job::published()->findOrFail($jobId);

        $application = Application::firstOrCreate(
            [
                'job_id' => $job->id,
                'applicant_id' => $applicant->id,
            ],
            [
                'status' => 'pending',
                'apply_date' => now(),
            ]
        );

        $this->statusMessage = $application->wasRecentlyCreated
            ? 'Application submitted!'
            : 'You already applied to this job.';

        $this->dispatch('application-created');
    }

    public function render(): View
    {
        $jobs = Job::published()
            ->with('employer.user')
            ->when($this->keyword, function ($query) {
                $query->where(function ($inner) {
                    $inner->where('title', 'like', "%{$this->keyword}%")
                        ->orWhere('description', 'like', "%{$this->keyword}%")
                        ->orWhere('requirements', 'like', "%{$this->keyword}%");
                });
            })
            ->when($this->location, fn ($q) => $q->where('location', 'like', "%{$this->location}%"))
            ->when($this->type, fn ($q) => $q->where('employment_type', $this->type))
            ->when($this->mode, fn ($q) => $q->where('work_setup', $this->mode))
            ->latest()
            ->paginate(10);

        return view('livewire.live-jobs-list', [
            'jobs' => $jobs,
        ]);
    }
}
