@extends('layouts.jobbridge')

@section('title', 'Employer Workspace')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;">
        <aside>
            <div class="sidebar-menu">
                <p class="menu-title">Employer Menu</p>
                <ul class="menu-list">
                    <li><a class="menu-link {{ request()->routeIs('employer.dashboard') ? 'active' : '' }}" href="{{ route('employer.dashboard') }}">Dashboard overview</a></li>
                    <li><a class="menu-link {{ request()->routeIs('employer.post-job') ? 'active' : '' }}" href="{{ route('employer.post-job') }}">Post a job</a></li>
                    <li><a class="menu-link {{ request()->routeIs('employer.manage-jobs') ? 'active' : '' }}" href="{{ route('employer.manage-jobs') }}">Manage job listings</a></li>
                    <li><a class="menu-link {{ request()->routeIs('employer.job-applicants', 'employer.job-applicants.*') ? 'active' : '' }}" href="{{ route('employer.job-applicants') }}">View applicants per job</a></li>
                    <li><a class="menu-link {{ request()->routeIs('employer.shortlist') ? 'active' : '' }}" href="{{ route('employer.shortlist') }}">Shortlist candidates</a></li>
                    <li><a class="menu-link {{ request()->routeIs('employer.messages', 'employer.messages.show') ? 'active' : '' }}" href="{{ route('employer.messages') }}">Messages / Inbox</a></li>
                    <li><a class="menu-link {{ request()->routeIs('employer.contracts') ? 'active' : '' }}" href="{{ route('employer.contracts') }}">Contracts & talent</a></li>
                    <li><a class="menu-link {{ request()->routeIs('employer.profile') || request()->routeIs('employer.settings') ? 'active' : '' }}" href="{{ route('employer.profile') }}">Company profile & settings</a></li>
                </ul>
            </div>
        </aside>
        <section class="glass" style="display:flex;flex-direction:column;gap:2rem;">
            <div>
                <h1>Employer dashboard</h1>
                <p class="muted">This is where job creators see their stats, applicants, and hiring insights.</p>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Company snapshot</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
                    <article class="glass" style="padding:1.25rem;">
                        <h3 style="margin:0 0 0.5rem 0;">{{ $employer->company_name ?? 'Add your company name' }}</h3>
                        <p class="muted" style="margin:0 0 0.35rem 0;">{{ $employer->industry ?? 'Set your industry' }}</p>
                        <p class="muted" style="margin:0;">{{ $employer->company_size ?? 'Add company size' }}</p>
                        @if ($employer->website)
                            <p style="margin:0.5rem 0 0;"><a href="{{ $employer->website }}" target="_blank" rel="noopener" class="chip">Visit website</a></p>
                        @endif
                        <p style="margin-top:0.75rem;">
                            <a class="chip" href="{{ route('employer.profile') }}">Edit company profile</a>
                        </p>
                    </article>
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Job insights overview</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    @foreach ([
                        ['label' => 'Active job posts', 'value' => $stats['open_jobs']],
                        ['label' => 'Total applicants', 'value' => $stats['applications']],
                        ['label' => 'Shortlisted candidates', 'value' => $stats['shortlisted']],
                    ] as $card)
                        <article class="glass" style="padding:1.25rem;">
                            <p class="muted" style="text-transform:uppercase;font-size:0.75rem;">{{ $card['label'] }}</p>
                            <p style="font-size:2rem;font-weight:600;margin:0;">{{ $card['value'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Recent applicants</h2>
                <div class="glass" style="overflow-x:auto;padding:1.25rem;">
                    <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
                        <thead>
                            <tr style="text-align:left;color:#94a3b8;">
                                <th style="padding-bottom:0.5rem;">Job</th>
                                <th>Applicants</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jobs as $job)
                                <tr>
                                    <td style="padding:0.5rem 0;">{{ $job->title }}</td>
                                    <td>{{ $job->applications_count ?? $job->applications()->count() }}</td>
                                    <td><span class="chip">{{ ucfirst($job->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="muted" style="padding:0.75rem 0;">No jobs yet. Post a role to see applicants here.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </section>
    </div>
@endsection
