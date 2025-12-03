<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Contract;
use App\Models\Employer;
use App\Models\Job;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class EmployerPageController extends Controller
{
    public function dashboard(): View
    {
        $employer = auth()->user()->ensureEmployerAccount();

        $jobs = $employer->jobs()
            ->with('employer.user')
            ->withCount('applications')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'open_jobs' => $employer->jobs()->where('status', 'open')->count(),
            'applications' => Application::whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))->count(),
            'shortlisted' => Application::whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))
                ->whereIn('status', ['reviewed', 'interview', 'offered', 'hired'])
                ->count(),
        ];

        return view('employer.dashboard', [
            'jobs' => $jobs,
            'stats' => $stats,
            'employer' => $employer,
        ]);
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
            'status' => ['required', 'in:pending,shortlisted,hired,rejected'],
        ]);

        $application->update([
            'status' => $data['status'],
            'status_changed_at' => now(),
        ]);

        // Manage contract lifecycle based on status
        if (in_array($data['status'], ['shortlisted', 'hired'], true)) {
            $contract = Contract::firstOrNew(['application_id' => $application->id]);
            $contract->fill([
                'job_id' => $application->job_id,
                'employer_id' => $employer->id,
                'applicant_id' => $application->applicant_id,
                'role_title' => $contract->role_title ?? ($application->job->title ?? 'Role'),
                'company_name' => $contract->company_name ?? ($employer->company_name ?? ($employer->user->name ?? 'Company')),
                'start_date' => $contract->start_date ?? now()->toDateString(),
                'rate' => $contract->rate ?? ($application->job->salary_range ?? null),
                'rate_type' => $contract->rate_type ?? 'salary',
                'notes' => $contract->notes ?? ($application->employer_note ?? null),
            ]);
            $contract->status = $data['status'] === 'hired' ? 'active' : 'draft';
            $contract->save();
        } elseif ($data['status'] === 'rejected') {
            $contract = Contract::where('application_id', $application->id)->first();
            if ($contract) {
                $contract->update(['status' => 'cancelled']);
            }
        }

        return back()->with('status', 'Application status updated.');
    }

    public function shortlist(): View
    {
        $employer = auth()->user()->employer;

        // Show candidates the employer has accepted/shortlisted (moving to interview or further)
        $applications = Application::with(['applicant.user', 'job', 'contract'])
            ->whereHas('job', fn ($q) => $q->where('employer_id', $employer->id))
            ->whereIn('status', ['shortlisted', 'hired'])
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

    public function editContract(Contract $contract)
    {
        $employer = auth()->user()->employer;

        if ($contract->employer_id !== $employer?->id) {
            return redirect()->route('employer.contracts')->with('error', 'Unauthorized.');
        }

        return view('employer.contracts-edit', compact('contract'));
    }

    public function updateContract(Request $request, Contract $contract)
    {
        $employer = auth()->user()->employer;

        if ($contract->employer_id !== $employer?->id) {
            return redirect()->route('employer.contracts')->with('error', 'Unauthorized.');
        }

        $data = $request->validate([
            'role_title' => ['nullable', 'string', 'max:255'],
            'rate' => ['nullable', 'string', 'max:255'],
            'rate_type' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:draft,active,completed,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $contract->update($data);

        return redirect()->route('employer.contracts')->with('success', 'Contract updated.');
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
