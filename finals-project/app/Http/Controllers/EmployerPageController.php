<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Employer;
use App\Models\Job;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EmployerPageController extends Controller
{
    public function dashboard(): View
    {
        return view('employer.dashboard');
    }

    public function postJob(): View
    {
        return view('employer.post-job');
    }

    public function manageJobs(): View
    {
        $jobs = Job::with('employer.user')
            ->latest()
            ->take(10)
            ->get();

        return view('employer.manage-jobs', compact('jobs'));
    }

    public function jobApplicants(Request $request): View
    {
        $applications = Application::with('applicant.user', 'job')
            ->when($request->filled('job_id'), fn ($q) => $q->where('job_id', $request->job_id))
            ->latest()
            ->take(12)
            ->get();

        return view('employer.job-applicants', compact('applications'));
    }

    public function shortlist(): View
    {
        $applicants = Applicant::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('employer.shortlist', compact('applicants'));
    }

    public function messages(): View
    {
        $messages = [];

        return view('employer.messages', compact('messages'));
    }

    public function contracts(): View
    {
        $contracts = [];

        return view('employer.contracts', compact('contracts'));
    }

    public function profile(): View
    {
        $employer = Employer::with('user')->where('user_id', auth()->id())->first();

        return view('employer.profile', compact('employer'));
    }
}
