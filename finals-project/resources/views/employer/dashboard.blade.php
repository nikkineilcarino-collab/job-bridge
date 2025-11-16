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
        <section class="glass">
            <h1>Employer dashboard</h1>
            <p class="muted">This is where job creators see their stats, applicants, and billing info.</p>

            <div class="grid section">
                <h2 style="margin-top:2rem;">Act instantly</h2>
                <div class="grid" style="gap:1.5rem;">
                    <form class="glass" method="POST" action="{{ route('jobs.store') }}">
                        @csrf
                        <h3>Post a role</h3>
                        <p class="muted">Employers can publish requisitions in seconds.</p>

                        <label>Employer
                            <input type="text" name="company" required placeholder="Company name" style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                        </label>

                        <label>Title
                            <input type="text" name="title" required placeholder="Job title" style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                        </label>

                        <label>Location
                            <input type="text" name="location" required placeholder="City / Remote" style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                        </label>

                        <label>Employment Type
                            <select name="employment_type" required style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                                <option value="full_time">Full time</option>
                                <option value="part_time">Part time</option>
                                <option value="contract">Contract</option>
                            </select>
                        </label>

                        <label>Work Setup
                            <select name="work_setup" required style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                                <option value="onsite">On-site</option>
                                <option value="hybrid">Hybrid</option>
                                <option value="remote">Remote</option>
                            </select>
                        </label>

                        <label>Role Highlights
                            <textarea name="description" rows="3" required style="width:100%;padding:0.75rem;margin-top:0.5rem;"></textarea>
                        </label>

                        <label>Requirements
                            <textarea name="requirements" rows="2" style="width:100%;padding:0.75rem;margin-top:0.5rem;"></textarea>
                        </label>

                        <label>Salary Range
                            <input type="text" name="salary_range" value="₱40k - ₱60k" style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                        </label>

                        <label>Tag Skills
                            <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:0.5rem;">
                                @foreach (['Laravel','Vue','React','Data Analysis','Communication','Project Management','Copywriting','Graphic Design'] as $skill)
                                    <span class="chip">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </label>

                        <button type="submit" class="primary-btn" style="margin-top:1rem;">Publish role</button>
                    </form>

                    <form class="glass" method="POST" action="{{ route('disputes.store') }}">
                        @csrf
                        <h3>Report concern</h3>
                        <p class="muted">Admins receive flagged content instantly.</p>

                        <label>Reporter
                            <input type="text" name="reported_by" required placeholder="Your name" style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                        </label>

                        <label>Target Type
                            <select name="target_type" required style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                                <option value="job">Job</option>
                                <option value="user">User</option>
                            </select>
                        </label>

                        <label>Target ID
                            <input type="text" name="target_id" required placeholder="Enter record ID" style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                        </label>

                        <label>Type
                            <select name="type" required style="width:100%;padding:0.75rem;margin-top:0.5rem;">
                                <option value="job_issue">Job Issue</option>
                                <option value="other">Other</option>
                            </select>
                        </label>

                        <label>Details
                            <textarea name="description" rows="4" style="width:100%;padding:0.75rem;margin-top:0.5rem;"></textarea>
                        </label>

                        <button type="submit" class="primary-btn" style="margin-top:1rem;">File dispute</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
