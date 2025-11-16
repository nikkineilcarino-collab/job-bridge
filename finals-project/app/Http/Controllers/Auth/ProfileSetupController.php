<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ProfileSetupRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProfileSetupController extends Controller
{
    public function edit(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->requiresProfileSetup()) {
            return redirect()->route($user->isEmployer() ? 'employer.dashboard' : 'employee.dashboard');
        }

        $applicant = $user->applicantProfile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        if ($user->hasCompletedProfile()) {
            return redirect()->route('employee.dashboard');
        }

        $applicant->load('skills');

        return Inertia::render('auth/profile-setup', [
            'profile' => [
                'bio' => $user->bio,
                'headline' => $applicant->headline,
                'location' => $applicant->location,
                'education' => $applicant->education,
                'experience_years' => $applicant->experience_years,
                'contact_info' => $applicant->contact_info,
                'availability' => $applicant->availability,
            ],
            'media' => [
                'avatar_url' => $user->avatar ? Storage::disk('public')->url($user->avatar) : null,
                'resume_url' => $applicant->resume_path ? Storage::disk('public')->url($applicant->resume_path) : null,
            ],
            'availableSkills' => Skill::orderBy('name')->pluck('name')->all(),
            'selectedSkills' => $applicant->skills->pluck('name')->all(),
        ]);
    }

    public function store(ProfileSetupRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->requiresProfileSetup()) {
            return redirect()->route($user->isEmployer() ? 'employer.dashboard' : 'employee.dashboard');
        }

        $applicant = $user->applicantProfile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->hasFile('resume')) {
            if ($applicant->resume_path) {
                Storage::disk('public')->delete($applicant->resume_path);
            }

            $applicant->resume_path = $request->file('resume')->store('resumes', 'public');
        }

        $user->bio = $data['bio'];
        $user->preferences = array_merge($user->preferences ?? [], [
            'profile_completed' => true,
        ]);
        $user->save();

        $applicant->fill([
            'headline' => $data['headline'],
            'contact_info' => $data['contact_info'] ?? null,
            'location' => $data['location'],
            'education' => $data['education'] ?? null,
            'experience_years' => $data['experience_years'] ?? null,
            'bio' => $data['bio'],
            'availability' => $data['availability'] ?? null,
        ])->save();

        $skillModels = $request->parsedSkills()
            ->map(function ($skill) {
                return Skill::firstOrCreate([
                    'name' => Str::title($skill),
                ]);
            });

        $skillIds = $skillModels
            ->pluck('id')
            ->mapWithKeys(fn ($id) => [$id => ['proficiency' => 'intermediate']])
            ->all();

        if ($skillIds) {
            $applicant->skills()->sync($skillIds);
        }

        $employeeProfile = $user->employeeProfile()->firstOrCreate();
        $employeeProfile->fill([
            'job_title' => $data['headline'],
            'years_experience' => (int) ($data['experience_years'] ?? 0),
            'skills' => $skillModels->pluck('name')->all(),
        ]);

        if ($applicant->resume_path) {
            $employeeProfile->resume_path = $applicant->resume_path;
        }

        $employeeProfile->save();

        return redirect()
            ->route('employee.dashboard')
            ->with('status', 'Thanks! Your profile is ready to go.');
    }
}
