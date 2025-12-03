@extends('layouts.jobbridge')

@section('title', 'My JobBridge Workspace')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:260px 1fr;gap:2rem;">
        <aside>
            <div class="sidebar-menu">
                <p class="menu-title">Employee Menu</p>

                <ul class="menu-list">
                    <li>
                        <a class="menu-link {{ request()->routeIs('employee.dashboard', 'dashboard') ? 'active' : '' }}"
                            href="{{ route('employee.dashboard') }}">
                            Dashboard overview
                        </a>
                    </li>

                    <li>
                        <a class="menu-link {{ request()->routeIs('employee.applications') ? 'active' : '' }}"
                            href="{{ route('employee.applications') }}">
                            My applications
                        </a>
                    </li>

                    <li>
                        <a class="menu-link {{ request()->routeIs('employee.saved-jobs') ? 'active' : '' }}"
                            href="{{ route('employee.saved-jobs') }}">
                            Saved jobs
                        </a>
                    </li>

                    <li>
                        <a class="menu-link {{ request()->routeIs('employee.messages.inbox', 'employee.messages.index', 'employee.messages.show') ? 'active' : '' }}"
                            href="{{ route('employee.messages.inbox') }}">
                            Messages / Inbox
                        </a>
                    </li>

                    <li>
                        <a class="menu-link {{ request()->routeIs('employee.contracts') ? 'active' : '' }}"
                            href="{{ route('employee.contracts') }}">
                            Contracts & engagements
                        </a>
                    </li>

                    <li>
                        <a class="menu-link {{ request()->routeIs('employee.profile') ? 'active' : '' }}"
                            href="{{ route('employee.profile') }}">
                            Profile & resume
                        </a>
                    </li>

                    <li>
                        <a class="menu-link {{ request()->routeIs('employee.settings') ? 'active' : '' }}"
                            href="{{ route('employee.settings') }}">
                            Account settings
                        </a>
                    </li>
                </ul>
            </div>
        </aside>
        <section class="glass" style="display:flex;flex-direction:column;gap:2rem;">
            <div>
                <h1>Employee dashboard</h1>
                <p class="muted">Track your applications, saved jobs, and opportunities.</p>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Career snapshot</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
                    <article class="glass" style="padding:1.25rem;">
                        <p class="muted" style="text-transform:uppercase;font-size:0.75rem;letter-spacing:0.05em;">Pipeline</p>
                        <p style="font-size:2.2rem;font-weight:700;margin:0;">{{ $stats['applied'] }}</p>
                        <p class="muted" style="margin:0.25rem 0 0;">Pending {{ $stats['pending'] }} • Shortlisted {{ $stats['shortlisted'] }} • Hired {{ $stats['hired'] }}</p>
                    </article>
                    <article class="glass" style="padding:1.25rem;">
                        <p class="muted" style="text-transform:uppercase;font-size:0.75rem;letter-spacing:0.05em;">Bookmarks</p>
                        <p style="font-size:2.2rem;font-weight:700;margin:0;">{{ $stats['saved'] }}</p>
                        <p class="muted" style="margin:0.25rem 0 0;">Saved jobs you plan to apply to.</p>
                    </article>
                    <article class="glass" style="padding:1.25rem;">
                        <p class="muted" style="text-transform:uppercase;font-size:0.75rem;letter-spacing:0.05em;">Profile health</p>
                        <p style="font-size:1.2rem;font-weight:700;margin:0;">{{ $applicant?->resume_path ? 'Resume on file' : 'Add your resume' }}</p>
                        <p class="muted" style="margin:0.25rem 0 0;">Keep your resume and details current for better matches.</p>
                    </article>
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Recent applications</h2>
                <div class="glass" style="padding:1rem;">
                    @if ($recentApplications->isEmpty())
                        <p class="muted" style="margin:0;">No applications yet. Browse live jobs to apply.</p>
                    @else
                        <div style="display:grid;gap:0.75rem;">
                            @foreach ($recentApplications as $application)
                                <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;border-bottom:1px solid rgba(148,163,184,0.15);padding-bottom:0.75rem;">
                                    <div>
                                        <p style="margin:0;font-weight:700;">{{ $application->job->title ?? 'Role' }}</p>
                                        <p class="muted" style="margin:0.2rem 0;">{{ $application->job->employer->company_name ?? 'Company' }}</p>
                                        <p class="muted" style="margin:0;">Applied: {{ optional($application->created_at)->format('M d, Y') }}</p>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:0.5rem;">
                                        <span class="chip">{{ ucfirst($application->status ?? 'pending') }}</span>
                                        <a class="chip" href="{{ route('employee.jobs.show', $application->job_id) }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">View</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Saved jobs</h2>
                <div class="glass" style="padding:1rem;">
                    @if ($recentSaved->isEmpty())
                        <p class="muted" style="margin:0;">You haven't saved any jobs yet.</p>
                    @else
                        <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                            @foreach ($recentSaved as $job)
                                <article class="glass" style="padding:1rem;">
                                    <h3 style="margin:0;">{{ $job->title }}</h3>
                                    <p class="muted" style="margin:0.2rem 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
                                    <p class="muted" style="margin:0;">{{ $job->location ?? 'Location' }}</p>
                                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.5rem;">
                                        <a class="chip" href="{{ route('employee.jobs.show', $job->id) }}" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">View & Apply</a>
                                        <form method="POST" action="{{ route('employee.saved-jobs.destroy', $job->id) }}" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="chip" style="border:none;background:rgba(255,255,255,0.08);">Remove</button>
                                        </form>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Suggested jobs</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    @forelse ($suggestedJobs as $job)
                        <article class="glass" style="padding:1.25rem;">
                            <h3 style="margin:0;">{{ $job->title }}</h3>
                            <p class="muted" style="margin:0.35rem 0;">{{ $job->employer->company_name ?? 'Company' }} — {{ $job->location ?? 'Location' }}</p>
                            <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
                            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.75rem;">
                                <a class="chip" href="{{ route('employee.jobs.show', $job->id) }}" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">View & Apply</a>
                                <form method="POST" action="{{ route('employee.saved-jobs.store', $job->id) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="chip" style="border:none;background:rgba(255,255,255,0.08);">Save</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="glass" style="padding:1rem;">
                            <p class="muted" style="margin:0;">No suggestions right now. Check back soon.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
