<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        $applicants = Applicant::with(['user', 'skills'])
            ->when($request->filled('skill'), function ($query) use ($request) {
                $query->whereHas('skills', fn ($q) => $q->where('name', 'like', "%{$request->skill}%"));
            })
            ->when($request->filled('location'), fn ($q) => $q->where('location', 'like', "%{$request->location}%"))
            ->orderBy('updated_at', 'desc')
            ->paginate($request->integer('per_page', 10));

        return response()->json($applicants);
    }

    public function store(Request $request)
    {
        $this->normalizeIncomingSkills($request);

        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'headline' => ['nullable', 'string', 'max:255'],
            'contact_info' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'bio' => ['nullable', 'string'],
            'availability' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'array'],
            'skills.*.id' => ['required_with:skills', 'exists:skills,id'],
            'skills.*.proficiency' => ['nullable', 'in:beginner,intermediate,advanced'],
        ]);

        $skills = $data['skills'] ?? [];
        unset($data['skills']);

        $applicant = Applicant::create($data);
        $this->syncSkills($applicant, $skills);

        return $this->respond($request, $applicant->load('skills', 'user'), 'Applicant profile created.', 201);
    }

    public function show(Applicant $applicant, Request $request)
    {
        $applicant->load(['user', 'skills', 'applications.job']);

        return response()->json($applicant);
    }

    public function update(Request $request, Applicant $applicant)
    {
        $this->normalizeIncomingSkills($request);

        $data = $request->validate([
            'headline' => ['nullable', 'string', 'max:255'],
            'contact_info' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'bio' => ['nullable', 'string'],
            'availability' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'array'],
            'skills.*.id' => ['required_with:skills', 'exists:skills,id'],
            'skills.*.proficiency' => ['nullable', 'in:beginner,intermediate,advanced'],
        ]);

        $skills = $data['skills'] ?? [];
        unset($data['skills']);

        $applicant->update($data);
        $this->syncSkills($applicant, $skills);

        return $this->respond($request, $applicant->load('skills', 'user'), 'Applicant profile updated.');
    }

    public function destroy(Request $request, Applicant $applicant)
    {
        $applicant->skills()->detach();
        $applicant->delete();

        return $this->respond($request, [], 'Applicant profile removed.');
    }

    public function recommendations(Applicant $applicant)
    {
        $applicant->load('skills');

        $jobs = Job::with(['skills', 'employer.user'])
            ->where('status', 'open')
            ->get()
            ->map(function (Job $job) use ($applicant) {
                $job->loadMissing('skills');

                return [
                    'job' => $job,
                    'match_score' => $job->matchScoreForApplicant($applicant),
                ];
            })
            ->sortByDesc('match_score')
            ->take(5)
            ->values();

        return response()->json($jobs);
    }

    protected function syncSkills(Applicant $applicant, array $skills): void
    {
        if (empty($skills)) {
            $applicant->skills()->sync([]);
            return;
        }

        $payload = collect($skills)->mapWithKeys(function ($skill) {
            $id = is_array($skill) ? $skill['id'] ?? null : $skill;

            if (! $id) {
                return [];
            }

            $proficiency = is_array($skill) ? $skill['proficiency'] ?? 'intermediate' : 'intermediate';

            return [$id => ['proficiency' => $proficiency]];
        })->toArray();

        if ($payload) {
            $applicant->skills()->sync($payload);
        }
    }

    protected function normalizeIncomingSkills(Request $request): void
    {
        if (! $request->has('skills')) {
            return;
        }

        $normalized = collect($request->input('skills', []))
            ->map(function ($skill) {
                return is_array($skill)
                    ? $skill
                    : ['id' => $skill, 'proficiency' => 'intermediate'];
            })
            ->all();

        $request->merge(['skills' => $normalized]);
    }
}
