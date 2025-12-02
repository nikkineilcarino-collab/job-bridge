<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applicant = Applicant::where('user_id', Auth::id())->first();

        $applications = Application::with(['applicant.user', 'job.employer.user'])
            ->when($applicant, fn ($q) => $q->where('applicant_id', $applicant->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at')
            ->paginate($request->integer('per_page', 15));

        return view('employee.applications', compact('applications', 'applicant'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'job_id' => ['required', 'exists:jobs,id'],
            'applicant_id' => ['required', 'exists:applicants,id'],
            'cover_letter' => ['nullable', 'string'],
        ]);

        $job = Job::findOrFail($data['job_id']);
        $applicant = Applicant::with('skills')->findOrFail($data['applicant_id']);

        $existing = Application::where('job_id', $job->id)
            ->where('applicant_id', $applicant->id)
            ->first();

        if ($existing) {
            return $this->respond($request, $existing, 'Application already exists.', 200);
        }

        $application = Application::create([
            'job_id' => $job->id,
            'applicant_id' => $applicant->id,
            'status' => 'pending',
            'apply_date' => now(),
            'cover_letter' => $data['cover_letter'] ?? null,
            'skill_snapshot' => $applicant->skills->pluck('name')->all(),
        ]);

        if ($request->expectsJson()) {
            return $this->respond($request, $application->load('applicant.user', 'job'), 'Application submitted.', 201);
        }

        return redirect()->back()->with('success', 'Application submitted successfully.');
    }

    public function show(Application $application)
    {
        return response()->json(
            $application->load('applicant.user', 'job.employer.user', 'interviews')
        );
    }

    public function update(Request $request, Application $application)
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:pending,reviewed,interview,offered,hired,rejected'],
            'cover_letter' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $application->update($data);

        return $this->respond($request, $application->fresh('applicant.user', 'job'), 'Application updated.');
    }

    public function destroy(Request $request, Application $application)
    {
        $application->delete();

        return $this->respond($request, [], 'Application archived.');
    }

    public function restore(Request $request, int $application)
    {
        $record = Application::withTrashed()->findOrFail($application);
        $record->restore();

        return $this->respond($request, $record->fresh('applicant.user', 'job'), 'Application restored.');
    }

    public function forceDelete(Request $request, int $application)
    {
        $record = Application::withTrashed()->findOrFail($application);
        $record->forceDelete();

        return $this->respond($request, [], 'Application permanently deleted.');
    }

    public function timeline(Application $application)
    {
        $statusMap = [
            'pending' => 'Application received',
            'reviewed' => 'Profile reviewed',
            'interview' => 'Interview scheduled',
            'offered' => 'Offer sent',
            'hired' => 'Hired',
            'rejected' => 'Application closed',
        ];

        $orderedStatuses = array_keys($statusMap);
        $currentIndex = array_search($application->status, $orderedStatuses, true);
        $currentIndex = $currentIndex === false ? 0 : $currentIndex;

        $timeline = collect($statusMap)
            ->map(function ($label, $status) use ($orderedStatuses, $currentIndex) {
                $statusIndex = array_search($status, $orderedStatuses, true);
                $statusIndex = $statusIndex === false ? 0 : $statusIndex;

                return [
                    'status' => $status,
                    'label' => $label,
                    'completed' => $statusIndex <= $currentIndex,
                ];
            })
            ->values();

        return response()->json([
            'application' => $application->load('applicant.user', 'job'),
            'timeline' => $timeline,
        ]);
    }
}
