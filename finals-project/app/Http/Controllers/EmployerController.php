<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;

class EmployerController extends Controller
{
    public function index(Request $request)
    {
        $employers = Employer::with(['user'])
            ->withCount(['jobs as open_jobs_count' => fn ($q) => $q->where('status', 'open')])
            ->orderByDesc('updated_at')
            ->paginate($request->integer('per_page', 10));

        // Render Blade view for admin UI
        if ($request->routeIs('admin.employers')) {
            return view('admin.employers', compact('employers'));
        }

        return response()->json($employers);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email'],
            'contact_number' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
        ]);

        $employer = Employer::create($data);

        return $this->respond($request, $employer->load('user'), 'Employer profile created.', 201);
    }

    public function show(Employer $employer)
    {
        return response()->json(
            $employer->load(['user', 'jobs.skills', 'jobs.applications'])
        );
    }

    public function update(Request $request, Employer $employer)
    {
        $data = $request->validate([
            'company_name' => ['sometimes', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email'],
            'contact_number' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
        ]);

        $employer->update($data);

        return $this->respond($request, $employer->fresh('user'), 'Employer profile updated.');
    }

    public function destroy(Request $request, Employer $employer)
    {
        $employer->jobs()->delete();
        $employer->delete();

        return $this->respond($request, [], 'Employer profile removed.');
    }

    public function analytics(Employer $employer)
    {
        $jobs = $employer->jobs()->withCount('applications')->get();
        $applicationsCount = $jobs->sum('applications_count');
        $openJobs = $jobs->where('status', 'open')->count();
        $timeToFill = $jobs->map(function ($job) {
            $hire = $job->applications()->where('status', 'hired')->orderBy('updated_at')->first();

            return $hire ? $hire->updated_at->diffInDays($job->created_at) : null;
        })->filter()->avg() ?? 0;

        return response()->json([
            'total_jobs' => $jobs->count(),
            'open_jobs' => $openJobs,
            'applications' => $applicationsCount,
            'avg_time_to_fill_days' => round($timeToFill, 1),
            'jobs' => $jobs,
        ]);
    }
}
