<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Dispute;
use App\Models\Employer;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->check() && auth()->user()->requiresProfileSetup() && ! auth()->user()->hasCompletedProfile()) {
            return redirect()->route('profile.setup');
        }

        $metrics = [
            'users' => User::count(),
            'applicants' => Applicant::count(),
            'employers' => Employer::count(),
            'open_jobs' => Job::where('status', 'open')->count(),
            'pending_disputes' => Dispute::whereIn('status', ['open', 'investigating'])->count(),
            'interviews_today' => Interview::whereDate('scheduled_time', now()->toDateString())->count(),
        ];

        $pipeline = Application::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentApplications = Application::with('applicant.user', 'job.employer.user')
            ->latest()
            ->take(6)
            ->get();

        $skills = Skill::withCount('jobs', 'applicants')
            ->orderByDesc('jobs_count')
            ->take(6)
            ->get();

        return view('dashboard', [
            'metrics' => $metrics,
            'pipeline' => $pipeline,
            'recentApplications' => $recentApplications,
            'skills' => $skills,
        ]);
    }
}
