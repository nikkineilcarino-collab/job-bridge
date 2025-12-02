@extends('layouts.jobbridge')

@section('title', 'Post a Job')

@section('content')
    <section class="section" style="max-width:980px;margin:auto;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;">
            <div>
                <h1 style="margin:0;">Post a job</h1>
                <p class="muted" style="margin:0.25rem 0 0;">Share a new opportunity with JobBridge talent.</p>
            </div>
            <a class="chip" href="{{ route('employer.manage-jobs') }}">Back to Manage Jobs</a>
        </div>

        @if ($errors->any())
            <div class="glass" style="margin-top:1rem;background:rgba(239,68,68,0.1);border-color:rgba(239,68,68,0.35);">
                <ul style="margin:0;padding-left:1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('employer.jobs.store') }}" method="POST" class="glass"
            style="margin-top:1.25rem;display:grid;gap:1.5rem;padding:1.5rem;">
            @csrf

            <section>
                <h2 style="margin:0 0 0.75rem;font-size:1.2rem;">Basic details</h2>
                <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;">
                    <div style="display:grid;gap:0.35rem;">
                        <label class="muted" style="font-weight:600;">Job title</label>
                        <input type="text" name="title" required value="{{ old('title') }}"
                            style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                    </div>
                    <div style="display:grid;gap:0.35rem;">
                        <label class="muted" style="font-weight:600;">Location</label>
                        <input type="text" name="location" required value="{{ old('location') }}"
                            placeholder="e.g., Makati, Remote"
                            style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                    </div>
                    <div style="display:grid;gap:0.35rem;">
                        <label class="muted" style="font-weight:600;">Employment type</label>
                        <select name="employment_type" required class="bridge-select">
                            <option value="">Select type</option>
                            <option value="full_time" @selected(old('employment_type') === 'full_time')>Full-time</option>
                            <option value="part_time" @selected(old('employment_type') === 'part_time')>Part-time</option>
                            <option value="contract" @selected(old('employment_type') === 'contract')>Contract</option>
                            <option value="internship" @selected(old('employment_type') === 'internship')>Internship</option>
                        </select>
                    </div>
                    <div style="display:grid;gap:0.35rem;">
                        <label class="muted" style="font-weight:600;">Work setup</label>
                        <select name="work_setup" required class="bridge-select">
                            <option value="">Select setup</option>
                            <option value="onsite" @selected(old('work_setup') === 'onsite')>Onsite</option>
                            <option value="remote" @selected(old('work_setup') === 'remote')>Remote</option>
                            <option value="hybrid" @selected(old('work_setup') === 'hybrid')>Hybrid</option>
                        </select>
                    </div>
                </div>
            </section>

            <section style="display:grid;gap:1rem;">
                <h2 style="margin:0;font-size:1.2rem;">Job details</h2>
                <div style="display:grid;gap:0.35rem;">
                    <label class="muted" style="font-weight:600;">Job description</label>
                    <textarea name="description" rows="5" required
                        style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">{{ old('description') }}</textarea>
                </div>
                <div style="display:grid;gap:0.35rem;">
                    <label class="muted" style="font-weight:600;">Requirements / Qualifications</label>
                    <textarea name="requirements" rows="4" required
                        style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">{{ old('requirements') }}</textarea>
                </div>
                <div style="display:grid;gap:0.35rem;max-width:320px;">
                    <label class="muted" style="font-weight:600;">Salary range</label>
                    <input type="text" name="salary_range" placeholder="e.g., ₱25,000 – ₱35,000 / month"
                        value="{{ old('salary_range') }}"
                        style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                </div>
            </section>

            <section style="display:grid;gap:1rem;">
                <h2 style="margin:0;font-size:1.2rem;">Application settings</h2>
                <div style="display:grid;gap:0.35rem;max-width:260px;">
                    <label class="muted" style="font-weight:600;">Application deadline</label>
                    <input type="date" name="application_deadline" value="{{ old('application_deadline') }}"
                        style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                </div>

                <div class="glass" style="padding:1rem;display:grid;gap:0.75rem;">
                    <p class="muted" style="margin:0;">How to receive applications?</p>
                    <label style="display:flex;align-items:center;gap:0.5rem;">
                        <input type="radio" name="application_method" value="platform" {{ old('application_method', 'platform') === 'platform' ? 'checked' : '' }}>
                        <span>Via JobBridge (default)</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:0.5rem;">
                        <input type="radio" name="application_method" value="email" {{ old('application_method') === 'email' ? 'checked' : '' }}>
                        <span>Send to email</span>
                    </label>
                    <div style="display:grid;gap:0.35rem;max-width:320px;">
                        <label class="muted" style="font-weight:600;">Application email (optional)</label>
                        <input type="email" name="apply_email" placeholder="jobs@company.com" value="{{ old('apply_email') }}"
                            style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                    </div>
                    <div style="display:grid;gap:0.35rem;max-width:220px;">
                        <label class="muted" style="font-weight:600;">Limit applicants (optional)</label>
                        <input type="number" name="max_applicants" min="1" value="{{ old('max_applicants') }}"
                            style="width:100%;padding:0.85rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                    </div>
                </div>
            </section>

            <section style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;border-top:1px solid rgba(148,163,184,0.2);padding-top:1rem;">
                <div class="muted">When ready, publish this job or keep it as a draft.</div>
                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                    <button name="status" value="draft" class="chip"
                        style="border:1px solid rgba(148,163,184,0.35);background:rgba(255,255,255,0.05);cursor:pointer;">
                        Save as draft
                    </button>
                    <button name="status" value="open" class="primary-btn">Publish job</button>
                </div>
            </section>
        </form>
    </section>
@endsection
