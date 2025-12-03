@extends('layouts.jobbridge')

@section('title', 'Admin Control Center')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:260px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3 style="margin-top:0;">Admin menu</h3>
            <ul style="list-style:none;padding-left:0;display:grid;gap:0.35rem;">
                <li><a class="menu-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">Users</a></li>
                <li><a class="menu-link {{ request()->routeIs('admin.employers') ? 'active' : '' }}" href="{{ route('admin.employers') }}">Jobs</a></li>
                <li><a class="menu-link {{ request()->routeIs('admin.jobs.trashed') ? 'active' : '' }}" href="{{ route('admin.jobs.trashed') }}">Trashed jobs</a></li>
                <li><a class="menu-link {{ request()->routeIs('admin.talents.show') ? 'active' : '' }}" href="{{ route('talents') }}">Talents</a></li>
                <li><a class="menu-link {{ request()->routeIs('admin.talents.trashed') ? 'active' : '' }}" href="{{ route('admin.talents.trashed') }}">Trashed talents</a></li>
                <li><a class="menu-link {{ request()->routeIs('admin.disputes') ? 'active' : '' }}" href="{{ route('admin.disputes') }}">Q &amp; A / Reports</a></li>
                <li><a class="menu-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}">Analytics</a></li>
            </ul>
        </aside>
        <section class="glass" style="display:flex;flex-direction:column;gap:1.5rem;">
            <div>
                <h1 style="margin:0;">Operations overview</h1>
                <p class="muted" style="margin:0.25rem 0 0;">Monitor users, jobs, disputes, and moderation activity.</p>
            </div>

            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
                @foreach ($metrics as $label => $value)
                    <article class="glass" style="padding:1.25rem;">
                        <p class="muted" style="text-transform:uppercase;font-size:0.75rem;letter-spacing:0.05em;">{{ \Illuminate\Support\Str::headline($label) }}</p>
                        <p style="font-size:2.3rem;font-weight:700;margin:0.35rem 0 0;">{{ number_format($value) }}</p>
                    </article>
                @endforeach
            </div>

            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
                <article class="glass">
                    <h3 style="margin-top:0;">Application pipeline</h3>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:0.4rem;">
                        @foreach ($pipeline as $status => $total)
                            <li style="display:flex;justify-content:space-between;align-items:center;">
                                <span class="muted">{{ ucfirst($status) }}</span>
                                <span class="chip">{{ $total }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>

                <article class="glass">
                    <h3 style="margin-top:0;">Recent applications</h3>
                    <div style="display:grid;gap:0.65rem;">
                        @foreach ($recentApplications as $application)
                            <div style="display:flex;justify-content:space-between;gap:0.75rem;flex-wrap:wrap;border-bottom:1px solid rgba(148,163,184,0.2);padding-bottom:0.4rem;">
                                <div>
                                    <p style="margin:0;font-weight:600;">{{ $application->job->title ?? 'Role' }}</p>
                                    <p class="muted" style="margin:0.1rem 0 0;">{{ $application->applicant->user->name ?? 'Applicant' }}</p>
                                </div>
                                <span class="chip">{{ ucfirst($application->status ?? 'pending') }}</span>
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="glass">
                    <h3 style="margin-top:0;">Top skills</h3>
                    <div style="display:grid;gap:0.4rem;">
                        @foreach ($skills as $skill)
                            <div style="display:flex;justify-content:space-between;">
                                <span>{{ $skill->name }}</span>
                                <span class="muted">{{ $skill->jobs_count }} jobs</span>
                            </div>
                        @endforeach
                    </div>
                </article>
            </div>
        </section>
    </div>
@endsection
