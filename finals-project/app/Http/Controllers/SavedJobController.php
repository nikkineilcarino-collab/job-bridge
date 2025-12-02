<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SavedJobController extends Controller
{
    public function destroy(Request $request, Job $job): RedirectResponse
    {
        $user = $request->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile;

        if (! $applicant) {
            return redirect()->back()->with('error', 'You need an applicant profile to manage saved jobs.');
        }

        $applicant->savedJobs()->detach($job->id);

        return redirect()->back()->with('success', 'Job removed from saved jobs.');
    }

    public function store(Request $request, Job $job): RedirectResponse
    {
        $user = $request->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile;

        if (! $applicant) {
            return redirect()->back()->with('error', 'You must be logged in as an employee to save jobs.');
        }

        $applicant->savedJobs()->syncWithoutDetaching([$job->id]);

        return redirect()->back()->with('success', 'Job saved to your Saved jobs.');
    }
}
