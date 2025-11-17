@extends('layouts.jobbridge')

@section('title', 'Employer Workspace')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3>Employer Menu</h3>
            <ul style="list-style:none;padding-left:0;">
                <li><a href="#">Dashboard overview</a></li>
                <li><a href="#">Post a job</a></li>
                <li><a href="#">Manage job listings</a></li>
                <li><a href="#">View applicants per job</a></li>
                <li><a href="#">Shortlist candidates</a></li>
                <li><a href="#">Messages / Inbox</a></li>
                <li><a href="#">Contracts & talent</a></li>
                <li><a href="#">Billing & payments</a></li>
                <li><a href="#">Company profile & settings</a></li>
            </ul>
        </aside>
        <section class="glass" style="display:flex;flex-direction:column;gap:2rem;">
            <div>
                <h1>Employer dashboard</h1>
                <p class="muted">This is where job creators see their stats, applicants, and billing info.</p>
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
                    <h2>Billing & payments</h2>
                    <p class="muted">Your subscription is active. Next invoice scheduled for <strong>Dec 5</strong>.</p>
                    <ul style="list-style:none;padding:0;margin:1rem 0 0 0;display:grid;gap:0.75rem;">
                        <li>
                            <div style="display:flex;justify-content:space-between;">
                                <span>Invoice #2451</span>
                                <span class="chip">Paid</span>
                            </div>
                        </li>
                        <li>
                            <div style="display:flex;justify-content:space-between;">
                                <span>Invoice #2440</span>
                                <span class="chip">Paid</span>
                            </div>
                        </li>
                        <li>
                            <div style="display:flex;justify-content:space-between;">
                                <span>Pro seat add-on</span>
                                <span class="chip" style="background:rgba(37,99,235,0.18);">Active</span>
                            </div>
                        </li>
                    </ul>
                </article>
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
                        <li>✔ Billing details</li>
                        <li>◻ Upload hiring guidelines</li>
                        <li>◻ Add culture photos</li>
                    </ul>
                </article>
            </div>
        </section>
    </div>
@endsection
