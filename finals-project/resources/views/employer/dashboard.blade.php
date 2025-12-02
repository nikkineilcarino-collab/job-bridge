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
                <h2>Quick actions</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    @foreach (['Post a job', 'Review applicants', 'Manage job listings', 'Invite team member', 'Share employer profile'] as $action)
                        <article class="glass" style="padding:1.25rem;">
                            <h3 style="margin:0 0 0.5rem 0;">{{ $action }}</h3>
                            <p class="muted" style="font-size:0.9rem;">Placeholder CTA for {{ strtolower($action) }}.</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Job insights overview</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    @foreach ([
                        ['label' => 'Active job posts', 'value' => 8],
                        ['label' => 'Total applicants', 'value' => 124],
                        ['label' => 'Jobs needing attention', 'value' => 3],
                        ['label' => 'Shortlisted candidates', 'value' => 17],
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
                                <th style="padding-bottom:0.5rem;">Name</th>
                                <th>Position applied for</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([
                                ['name' => 'Ava Santiago', 'role' => 'Product Designer', 'status' => 'Reviewing'],
                                ['name' => 'Miguel Flores', 'role' => 'Laravel Developer', 'status' => 'Interview set'],
                                ['name' => 'Isabella Cruz', 'role' => 'Customer Success Lead', 'status' => 'Shortlisted'],
                            ] as $applicant)
                                <tr>
                                    <td style="padding:0.5rem 0;">{{ $applicant['name'] }}</td>
                                    <td>{{ $applicant['role'] }}</td>
                                    <td><span class="chip">{{ $applicant['status'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section" style="display:grid;gap:1.5rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));margin:0;padding:0;">
                <article class="glass" style="padding:1.25rem;">
                    <h2>Company completion</h2>
                    <p class="muted">Complete your company profile to boost candidate trust.</p>
                    <div style="margin:1rem 0;">
                        <div style="height:10px;background:rgba(255,255,255,0.08);border-radius:999px;">
                            <div style="width:72%;height:100%;background:linear-gradient(90deg,#3a86ff,#8257e5);border-radius:999px;"></div>
                        </div>
                        <p style="margin:0.5rem 0 0;font-weight:600;">72% complete</p>
                    </div>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:0.5rem;font-size:0.95rem;">
                        <li>✔ Brand story</li>
                        <li>◻ Upload hiring guidelines</li>
                        <li>◻ Add culture photos</li>
                    </ul>
                </article>
            </div>
        </section>
    </div>
@endsection
