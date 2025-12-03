<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['keyword', 'location', 'employment_type', 'status']);

        $jobs = Job::with(['employer.user', 'skills'])
            ->search($filters)
            ->when($request->filled('skill'), function ($query) use ($request) {
                $query->whereHas('skills', fn ($q) => $q->where('name', 'like', "%{$request->skill}%"));
            })
            ->withCount([
                'applications as pending_applications_count' => fn ($q) => $q->where('status', 'pending'),
            ])
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return view('employee.jobs', compact('jobs', 'filters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employer_id' => ['required', 'exists:employers,id'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'employment_type' => ['required', 'string', 'max:255'],
            'work_setup' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'salary_range' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:draft,open,paused,closed'],
            'posted_date' => ['nullable', 'date'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
        ]);

        $skills = $data['skills'] ?? [];
        unset($data['skills']);

        $data['posted_date'] = $data['posted_date'] ?? now();

        $job = Job::create($data);
        $job->skills()->sync($skills);

        return $this->respond($request, $job->load('skills', 'employer.user'), 'Job created successfully.', 201);
    }

    public function show(Job $job)
    {
        $job->load(['employer.user', 'skills']);

        return view('employee.jobs-show', compact('job'));
    }

    public function update(Request $request, Job $job)
    {
        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'location' => ['sometimes', 'string', 'max:255'],
            'employment_type' => ['sometimes', 'string', 'max:255'],
            'work_setup' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'requirements' => ['nullable', 'string'],
            'salary_range' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:draft,open,paused,closed'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
        ]);

        $skills = $data['skills'] ?? null;
        unset($data['skills']);

        $job->update($data);

        if (! is_null($skills)) {
            $job->skills()->sync($skills);
        }

        return $this->respond($request, $job->fresh('skills', 'employer.user'), 'Job updated.');
    }

    public function destroy(Request $request, Job $job)
    {
        $job->delete();

        return $this->respond($request, [], 'Job archived.');
    }

    public function restore(Request $request, int $job)
    {
        $jobModel = Job::withTrashed()->findOrFail($job);
        $jobModel->restore();

        return $this->respond($request, $jobModel->fresh('skills'), 'Job restored.');
    }

    public function forceDelete(Request $request, int $job)
    {
        $jobModel = Job::withTrashed()->findOrFail($job);
        $jobModel->forceDelete();

        return $this->respond($request, [], 'Job permanently removed.');
    }

    public function matches(Job $job)
    {
        $job->load('skills');

        $applicants = Applicant::with(['skills', 'user'])
            ->get()
            ->map(function (Applicant $applicant) use ($job) {
                return [
                    'applicant' => $applicant,
                    'match_score' => $job->matchScoreForApplicant($applicant),
                ];
            })
            ->sortByDesc('match_score')
            ->take(5)
            ->values();

        return response()->json($applicants);
    }

    public function instantApply(Request $request, Job $job)
    {
        $data = $request->validate([
            'applicant_id' => ['required', 'exists:applicants,id'],
            'cover_letter' => ['nullable', 'string'],
        ]);

        $job->loadMissing('skills');
        $applicant = Applicant::with('skills')->findOrFail($data['applicant_id']);

        $existing = $job->applications()
            ->where('applicant_id', $data['applicant_id'])
            ->first();

        if ($existing) {
            return $this->respond($request, $existing, 'You already applied to this job.', 200);
        }

        $snapshot = $applicant->skills->pluck('name')->all();

        $application = $job->applications()->create([
            'applicant_id' => $data['applicant_id'],
            'status' => 'pending',
            'apply_date' => now(),
            'cover_letter' => $data['cover_letter'] ?? null,
            'skill_snapshot' => $snapshot,
        ]);

        return $this->respond($request, $application->load('applicant.user'), 'Application submitted.', 201);
    }

    public function analytics()
    {
        $topLocations = Job::select('location', DB::raw('count(*) as total'))
            ->groupBy('location')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return response()->json([
            'open_jobs' => Job::where('status', 'open')->count(),
            'applications' => Application::count(),
            'hires' => Application::where('status', 'hired')->count(),
            'top_locations' => $topLocations,
        ]);
    }

    /**
     * Admin view of a single job posting for review/takedown.
     */
    public function adminShow(Job $job)
    {
        $job->load(['employer.user', 'skills']);

        return view('admin.job-review', compact('job'));
    }

    /**
     * Admin takedown/removal of a job posting.
     */
    public function adminRemove(Job $job)
    {
        $job->delete();

        return redirect()->route('admin.jobs')->with('status', 'Job removed.');
    }

    /**
     * Admin list of soft-deleted jobs for review/restore.
     */
    public function adminTrashed()
    {
        $jobs = Job::onlyTrashed()->with('employer')->orderByDesc('deleted_at')->paginate(20);

        return view('admin.jobs-trashed', compact('jobs'));
    }

    /**
     * Admin restore a soft-deleted job.
     */
    public function adminRestore(int $jobId)
    {
        $job = Job::onlyTrashed()->findOrFail($jobId);
        $job->restore();

        return redirect()->route('admin.jobs.trashed')->with('status', 'Job restored.');
    }

    public function publicIndex(Request $request)
    {
        $filters = $request->only(['keyword', 'location', 'employment_type', 'work_setup']);

        $jobs = Job::with('employer')
            ->where('status', 'open')
            ->when($filters['keyword'] ?? null, function ($query, $keyword) {
                $query->where(function ($inner) use ($keyword) {
                    $inner->where('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('requirements', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['location'] ?? null, fn ($q, $location) => $q->where('location', 'like', "%{$location}%"))
            ->when($filters['employment_type'] ?? null, fn ($q, $type) => $q->where('employment_type', $type))
            ->when($filters['work_setup'] ?? null, fn ($q, $mode) => $q->where('work_setup', $mode))
            ->orderByDesc('posted_date')
            ->paginate(10)
            ->appends($filters);

        $savedJobIds = [];

        if (auth()->check() && ! auth()->user()->isEmployer()) {
            $applicant = auth()->user()->applicant ?? auth()->user()->applicantProfile ?? auth()->user()->ensureApplicantProfile();
            $savedJobIds = $applicant->savedJobs()->pluck('job_id')->all();
        }

        return view('live-jobs', [
            'jobs' => $jobs,
            'filters' => $filters,
            'savedJobIds' => $savedJobIds,
        ]);
    }
}
