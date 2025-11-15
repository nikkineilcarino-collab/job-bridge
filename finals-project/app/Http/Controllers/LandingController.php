<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Dispute;
use App\Models\Employer;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Skill;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()?->needsRoleSelection()) {
            return redirect()->route('account.select');
        }

        if ($request->user()?->requiresProfileSetup() && ! $request->user()->hasCompletedProfile()) {
            return redirect()->route('profile.setup');
        }

        $stats = [
            'active_jobs' => Job::where('status', 'open')->count(),
            'applications_this_week' => Application::where('created_at', '>=', now()->subWeek())->count(),
            'hires' => Application::where('status', 'hired')->count(),
            'upcoming_interviews' => Interview::whereBetween('scheduled_time', [now(), now()->addWeek()])->count(),
        ];

        $jobs = Job::with('employer.user', 'skills')
            ->latest()
            ->take(6)
            ->get();

        $skills = Skill::withCount('jobs')
            ->orderByDesc('jobs_count')
            ->take(8)
            ->get();

        $applicants = Applicant::with('user', 'skills')->latest()->take(5)->get();
        $employers = Employer::with('user')->latest()->take(5)->get();
        $interviews = Interview::with('application.applicant.user', 'application.job.employer')
            ->orderBy('scheduled_time')
            ->take(4)
            ->get();

        $disputes = Dispute::active()->latest()->take(3)->get();

        $learningTracks = [
            [
                'title' => 'Future-Ready Developer',
                'skills' => ['Laravel', 'Vue', 'Docker'],
                'provider' => 'DICT x TESDA',
            ],
            [
                'title' => 'Data Analytics Jumpstart',
                'skills' => ['SQL', 'Data Studio', 'Storytelling'],
                'provider' => 'UP NCPAG',
            ],
            [
                'title' => 'Service Excellence Sprint',
                'skills' => ['Communication', 'Conflict Resolution', 'Empathy'],
                'provider' => 'DOST-ICTO',
            ],
        ];

        $matches = [];

        if ($applicants->isNotEmpty()) {
            $sampleApplicant = $applicants->first();
            $sampleApplicant->loadMissing('skills');

            $matches = Job::with('skills', 'employer.user')
                ->where('status', 'open')
                ->get()
                ->map(function (Job $job) use ($sampleApplicant) {
                    return [
                        'job' => $job,
                        'score' => $job->matchScoreForApplicant($sampleApplicant),
                    ];
                })
                ->sortByDesc('score')
                ->take(3)
                ->values();
        }

        return view('landing', [
            'stats' => $stats,
            'jobs' => $jobs,
            'skills' => $skills,
            'applicants' => $applicants,
            'employers' => $employers,
            'interviews' => $interviews,
            'disputes' => $disputes,
            'learningTracks' => $learningTracks,
            'matches' => $matches,
        ]);
    }
}
