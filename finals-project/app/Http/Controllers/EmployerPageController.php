<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Contract;
use App\Models\Employer;
use App\Models\Job;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EmployerPageController extends Controller
{
    public function dashboard(): View
    {
        $jobs = Job::with('employer.user')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'open_jobs' => $jobs->where('status', 'open')->count(),
            'applications' => Application::count(),
            'shortlisted' => 0,
        ];

        return view('employer.dashboard', compact('jobs', 'stats'));
    }

    public function postJob(): View
    {
        return view('employer.post-job');
    }

    public function manageJobs(): View
    {
        $employer = auth()->user()->ensureEmployerAccount();

        $statusFilter = request()->query('status', '');
        $sort = request()->query('sort', 'newest');

        $jobs = $employer->jobs()
            ->withCount('applications')
            ->when($statusFilter && in_array($statusFilter, ['open', 'closed', 'draft'], true), fn ($q) => $q->where('status', $statusFilter))
            ->when($sort === 'oldest', fn ($q) => $q->orderBy('posted_date')->orderBy('created_at'))
            ->when($sort === 'most-applicants', fn ($q) => $q->orderByDesc('applications_count'))
            ->when(! in_array($sort, ['oldest', 'most-applicants'], true), fn ($q) => $q->orderByDesc('posted_date')->orderByDesc('created_at'))
            ->get();

        return view('employer.manage-jobs', [
            'jobs' => $jobs,
            'statusFilter' => $statusFilter,
            'sort' => $sort,
        ]);
    }

    public function jobApplicants(Request $request): View
    {
        $employer = auth()->user()->employer;

        $applications = Application::with(['job', 'applicant.user'])
            ->whereHas('job', function ($query) use ($employer) {
                $query->where('employer_id', $employer->id);
            })
            ->when($request->filled('job_id'), fn ($q) => $q->where('job_id', $request->job_id))
            ->latest()
            ->get();

        return view('employer.job-applicants', compact('applications'));
    }

    public function updateApplicationStatus(Request $request, Application $application)
    {
        $employer = auth()->user()->employer;

        if (! $employer || $application->job->employer_id !== $employer->id) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:pending,reviewed,interview,offered,hired,rejected'],
        ]);

        $application->update([
            'status' => $data['status'],
            'status_changed_at' => now(),
        ]);

        // Auto-create a contract record for accepted/next-phase candidates
        if (in_array($data['status'], ['reviewed', 'interview', 'offered', 'hired'], true)) {
            Contract::firstOrCreate(
                [
                    'application_id' => $application->id,
                ],
                [
                    'job_id' => $application->job_id,
                    'employer_id' => $employer->id,
                    'applicant_id' => $application->applicant_id,
                    'role_title' => $application->job->title ?? 'Role',
                    'company_name' => $employer->company_name ?? ($employer->user->name ?? 'Company'),
                    'status' => 'draft',
                    'start_date' => now()->toDateString(),
                    'rate' => $application->job->salary_range ?? null,
                    'rate_type' => 'salary',
                    'notes' => $application->employer_note ?? null,
                ]
            );
        }

        return back()->with('status', 'Application status updated.');
    }

    public function shortlist(): View
    {
        $employer = auth()->user()->employer;

        // Show candidates the employer has accepted/shortlisted (moving to interview or further)
        $applications = Application::with(['applicant.user', 'job'])
            ->whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))
            ->whereIn('status', ['reviewed', 'interview', 'offered', 'hired'])
            ->latest('status_changed_at')
            ->latest()
            ->get();

        return view('employer.shortlist', compact('applications'));
    }

    public function messages(): View
    {
        $messages = [
            ['from' => 'Candidate A', 'preview' => 'I am interested in the role.'],
            ['from' => 'Candidate B', 'preview' => 'Following up on my application.'],
        ];

        return view('employer.messages', compact('messages'));
    }

    public function contracts(): View
    {
        $employer = auth()->user()->employer;

        $contracts = Contract::with(['applicant.user', 'job'])
            ->where('employer_id', $employer->id)
            ->latest()
            ->get();

        return view('employer.contracts', compact('contracts'));
    }

    public function profile(): View
    {
        $employer = Employer::with('user')->where('user_id', auth()->id())->first();

        return view('employer.profile', compact('employer'));
    }

    public function updateProfile(Request $request)
    {
        $employer = Employer::where('user_id', auth()->id())->first();

        if (! $employer) {
            return redirect()->back()->with('error', 'Employer profile not found.');
        }

        $data = $request->validate([
            'company_name' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'company_size' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'website' => ['nullable', 'string', 'max:255'],
            'hr_contact' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('company-logos', 'public');
        }

        $employer->fill([
            'company_name' => $data['company_name'] ?? $employer->company_name,
            'industry' => $data['industry'] ?? $employer->industry,
            'company_size' => $data['company_size'] ?? $employer->company_size,
            'description' => $data['description'] ?? $employer->description,
            'website' => $data['website'] ?? $employer->website,
            'hr_contact' => $data['hr_contact'] ?? $employer->hr_contact,
            'address' => $data['address'] ?? $employer->address,
            'logo_path' => $data['logo_path'] ?? $employer->logo_path,
        ])->save();

        return redirect()->back()->with('success', 'Company profile updated.');
    }

    public function settings(): View
    {
        $employer = Employer::with('user')->where('user_id', auth()->id())->first();

        return view('employer.settings', compact('employer'));
    }
}
