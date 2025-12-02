<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployerJobController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $employer = $request->user()->ensureEmployerAccount();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'employment_type' => ['required', 'in:full_time,part_time,contract,internship'],
            'work_setup' => ['required', 'in:onsite,remote,hybrid'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'salary_range' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:open,draft'],
            'application_deadline' => ['nullable', 'date'],
            'apply_email' => ['nullable', 'email'],
            'max_applicants' => ['nullable', 'integer', 'min:1'],
            'application_method' => ['nullable', 'in:platform,email'],
        ]);

        $metadata = array_filter([
            'application_deadline' => $data['application_deadline'] ?? null,
            'application_method' => $data['application_method'] ?? 'platform',
            'apply_email' => $data['apply_email'] ?? null,
            'max_applicants' => $data['max_applicants'] ?? null,
        ], fn ($value) => ! is_null($value) && $value !== '');

        $status = $data['status'] ?? Job::STATUS_DRAFT;

        $job = Job::create([
            'employer_id' => $employer->id,
            'title' => $data['title'],
            'location' => $data['location'],
            'employment_type' => $data['employment_type'],
            'work_setup' => $data['work_setup'],
            'description' => $data['description'],
            'requirements' => $data['requirements'],
            'salary_range' => $data['salary_range'] ?? null,
            'status' => $status,
            'posted_date' => $status === Job::STATUS_OPEN ? now() : null,
            'metadata' => $metadata ?: null,
        ]);

        return redirect()->route('employer.manage-jobs')->with('status', 'Job created successfully.');
    }

    public function edit(Request $request, Job $job): RedirectResponse|View
    {
        $employerId = $request->user()->ensureEmployerAccount()->id;

        if ($job->employer_id !== $employerId) {
            return redirect()->route('employer.manage-jobs')->with('error', 'You cannot edit this job.');
        }

        return view('employer.edit-job', compact('job'));
    }

    public function close(Request $request, Job $job): RedirectResponse
    {
        $employerId = $request->user()->ensureEmployerAccount()->id;

        if ($job->employer_id !== $employerId) {
            return redirect()->route('employer.manage-jobs')->with('error', 'You cannot modify this job.');
        }

        $job->update(['status' => Job::STATUS_CLOSED]);

        return redirect()->route('employer.manage-jobs')->with('status', 'Job marked as closed.');
    }

    public function destroy(Request $request, Job $job): RedirectResponse
    {
        $employerId = $request->user()->ensureEmployerAccount()->id;

        if ($job->employer_id !== $employerId) {
            return redirect()->route('employer.manage-jobs')->with('error', 'You cannot delete this job.');
        }

        $job->delete();

        return redirect()->route('employer.manage-jobs')->with('status', 'Job deleted.');
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $employerId = $request->user()->ensureEmployerAccount()->id;

        if ($job->employer_id !== $employerId) {
            return redirect()->route('employer.manage-jobs')->with('error', 'You cannot update this job.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'max:255'],
            'work_setup' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:open,closed,draft,paused,published,active'],
            'posted_date' => ['nullable', 'date'],
        ]);

        $job->update($data);

        return redirect()->route('employer.manage-jobs')->with('status', 'Job updated.');
    }
}
