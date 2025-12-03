<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Skill;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SkillGraphController extends Controller
{
    public function index(): View
    {
        $skills = Skill::withCount(['jobs', 'applicants'])
            ->orderByDesc('jobs_count')
            ->take(9)
            ->get(['id', 'name', 'category']);

        $roles = Job::query()
            ->select([
                'title',
                DB::raw('count(*) as openings'),
                DB::raw("sum(case when applications.status = 'hired' then 1 else 0 end) as hires"),
            ])
            ->leftJoin('applications', 'applications.job_id', '=', 'jobs.id')
            ->where('jobs.status', 'open')
            ->groupBy('title')
            ->orderByDesc('openings')
            ->limit(8)
            ->get();

        $velocity = [
            'active_jobs' => Job::where('status', 'open')->count(),
            'hires' => DB::table('applications')->where('status', 'hired')->count(),
        ];

        return view('pages.skill-graph', [
            'skills' => $skills,
            'roles' => $roles,
            'velocity' => $velocity,
        ]);
    }
}
