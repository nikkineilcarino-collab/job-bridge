<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * Show current employee's applications.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile;

        if (! $applicant) {
            return redirect()->route('employee.jobs')->with('error', 'Create an applicant profile to view applications.');
        }

        $applications = Application::with(['job.employer.user', 'contract'])
            ->where('applicant_id', $applicant->id)
            ->latest()
            ->get();

        return view('employee.applications.index', compact('applications'));
    }

    public function store(Request $request, Job $job)
    {
        // Only employees can apply. Ensure they have an Applicant profile record.
        $user = Auth::user();

        if (! $user) {
            abort(403, 'Only employee accounts can apply for jobs.');
        }

        // Some users may not yet have an applicant profile row; create it on-the-fly.
        $applicant = $user->applicant ?? $user->applicantProfile ?? $user->ensureApplicantProfile();

        // Prevent duplicate application for the same job
        $existing = Application::where('job_id', $job->id)
            ->where('applicant_id', $applicant->id)
            ->first();

        if ($existing) {
            return redirect()
                ->route('employee.jobs.show', $job)
                ->with('status', 'You already applied for this job.');
        }

        $validated = $request->validate([
            'cover_letter'   => ['nullable', 'string'],
            'portfolio_url'  => ['nullable', 'url'],
            'employer_note'  => ['nullable', 'string'],
            'resume'         => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'return_to'      => ['nullable', 'url'],
        ]);

        $resumePath = null;

        if ($request->hasFile('resume')) {
            // store in storage/app/public/resumes
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        $application = Application::create([
            'job_id'        => $job->id,
            'applicant_id'  => $applicant->id,
            'cover_letter'  => $validated['cover_letter'] ?? 'I am interested in this role.',
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'employer_note' => $validated['employer_note'] ?? null,
            'resume_path'   => $resumePath,
            'status'        => 'pending',
        ]);

        if (! empty($validated['return_to'])) {
            return redirect($validated['return_to'])->with('status', 'Application submitted successfully.');
        }

        return redirect()
            ->route('employee.jobs.show', $job)
            ->with('status', 'Application submitted successfully.');
    }
}
