<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class EmployeePageController extends Controller
{
    public function dashboard(): View
    {
        $user = auth()->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile ?? $user?->ensureApplicantProfile();

        $suggestedJobs = Job::with('employer.user')
            ->where('status', 'open')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'applied' => $applicant ? $applicant->applications()->count() : 0,
            'pending' => $applicant ? $applicant->applications()->where('status', 'pending')->count() : 0,
            'shortlisted' => $applicant ? $applicant->applications()->whereIn('status', ['shortlisted', 'hired'])->count() : 0,
            'hired' => $applicant ? $applicant->applications()->where('status', 'hired')->count() : 0,
            'saved' => $applicant ? $applicant->savedJobs()->count() : 0,
        ];

        $recentApplications = $applicant
            ? $applicant->applications()
                ->with(['job.employer'])
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $recentSaved = $applicant
            ? $applicant->savedJobs()->with('employer')->latest('saved_jobs.created_at')->take(3)->get()
            : collect();

        return view('employee.dashboard', compact('suggestedJobs', 'stats', 'recentApplications', 'recentSaved', 'applicant'));
    }

    public function savedJobs(): View
    {
        $user = auth()->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile;

        $savedJobs = $applicant
            ? $applicant->savedJobs()
                ->with('employer')
                ->with(['applications' => fn ($q) => $q->where('applicant_id', $applicant->id)])
                ->get()
            : collect();

        return view('employee.saved-jobs', compact('savedJobs', 'applicant'));
    }

    public function messages(): View
    {
        $messages = [
            ['from' => 'Employer A', 'preview' => 'We reviewed your application.'],
            ['from' => 'Employer B', 'preview' => 'Can we schedule an interview?'],
        ];

        return view('employee.messages', compact('messages'));
    }

    public function contracts(): View
    {
        $user = auth()->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile;

        $contracts = $applicant
            ? Contract::with(['job.employer.user'])
                ->where('applicant_id', $applicant->id)
                ->latest()
                ->get()
            : collect();

        return view('employee.contracts', compact('contracts'));
    }

    public function profile(): View
    {
        $user = auth()->user();

        return view('employee.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile;

        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
            'links' => ['nullable', 'string'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'resume' => ['nullable', 'mimes:pdf', 'max:5120'],
            'skills' => ['nullable', 'string'],
            'education_level' => ['nullable', 'string', 'max:255'],
            'experience_summary' => ['nullable', 'string'],
            'expected_salary' => ['nullable', 'string', 'max:255'],
            'employment_preference' => ['nullable', 'string', 'max:255'],
            'languages' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('profile_photo')) {
            $data['avatar'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user->fill([
            'phone' => $data['phone'] ?? $user->phone,
            'address' => $data['address'] ?? $user->address,
            'bio' => $data['bio'] ?? $user->bio,
            'links' => $data['links'] ?? $user->links,
            'avatar' => $data['avatar'] ?? $user->avatar,
        ])->save();

        if ($applicant) {
            if ($request->hasFile('resume')) {
                $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
            }

            $applicant->fill([
                'resume_path' => $data['resume_path'] ?? $applicant->resume_path,
                'skills' => $data['skills'] ?? $applicant->skills,
                'education_level' => $data['education_level'] ?? $applicant->education_level,
                'experience_summary' => $data['experience_summary'] ?? $applicant->experience_summary,
                'expected_salary' => $data['expected_salary'] ?? $applicant->expected_salary,
                'employment_preference' => $data['employment_preference'] ?? $applicant->employment_preference,
                'languages' => $data['languages'] ?? $applicant->languages,
            ])->save();
        }

        return redirect()->back()->with('success', 'Profile updated.');
    }

    public function settings(): View
    {
        $user = auth()->user();

        return view('employee.settings', compact('user'));
    }

    public function earnings(): View
    {
        $earnings = [
            ['label' => 'This month', 'amount' => 0],
            ['label' => 'Last month', 'amount' => 0],
        ];

        return view('employee.earnings', compact('earnings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = $request->user();
        $applicant = $user?->applicant ?? $user?->applicantProfile;

        if (! $applicant) {
            return redirect()->back()->with('error', 'Applicant profile not found.');
        }

        $data = $request->validate([
            'preferred_roles' => ['nullable', 'string'],
            'preferred_locations' => ['nullable', 'string'],
            'employment_types' => ['nullable', 'array'],
            'employment_types.*' => ['string'],
            'work_setup_preference' => ['nullable', 'string'],
            'expected_salary_min' => ['nullable', 'integer'],
            'expected_salary_max' => ['nullable', 'integer'],
            'job_alert_frequency' => ['nullable', 'in:weekly,twice-a-month,monthly,off'],
            'profile_visibility' => ['nullable', 'in:public,employers,private'],
            'resume_visibility' => ['nullable', 'boolean'],
            'contactable_by_employers' => ['nullable', 'boolean'],
            'notify_application_updates' => ['nullable', 'boolean'],
            'notify_new_messages' => ['nullable', 'boolean'],
            'notify_new_matches' => ['nullable', 'boolean'],
            'two_factor_enabled' => ['nullable', 'boolean'],
        ]);

        $employmentTypes = $request->input('employment_types', []);
        $applicant->fill([
            'preferred_roles' => $data['preferred_roles'] ?? $applicant->preferred_roles,
            'preferred_locations' => $data['preferred_locations'] ?? $applicant->preferred_locations,
            'employment_types' => $employmentTypes ? implode(',', $employmentTypes) : null,
            'work_setup_preference' => $data['work_setup_preference'] ?? $applicant->work_setup_preference,
            'expected_salary_min' => $data['expected_salary_min'] ?? $applicant->expected_salary_min,
            'expected_salary_max' => $data['expected_salary_max'] ?? $applicant->expected_salary_max,
            'job_alert_frequency' => $data['job_alert_frequency'] ?? $applicant->job_alert_frequency,
            'profile_visibility' => $data['profile_visibility'] ?? $applicant->profile_visibility,
            'resume_visibility' => isset($data['resume_visibility']) ? (bool) $data['resume_visibility'] : false,
            'contactable_by_employers' => isset($data['contactable_by_employers']) ? (bool) $data['contactable_by_employers'] : false,
            'notify_application_updates' => isset($data['notify_application_updates']) ? (bool) $data['notify_application_updates'] : false,
            'notify_new_messages' => isset($data['notify_new_messages']) ? (bool) $data['notify_new_messages'] : false,
            'notify_new_matches' => isset($data['notify_new_matches']) ? (bool) $data['notify_new_matches'] : false,
            'two_factor_enabled' => isset($data['two_factor_enabled']) ? (bool) $data['two_factor_enabled'] : false,
        ])->save();

        return redirect()->back()->with('success', 'Account settings updated.');
    }
}
