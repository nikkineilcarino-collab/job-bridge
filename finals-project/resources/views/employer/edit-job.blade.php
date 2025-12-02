@extends('layouts.jobbridge')

@section('title', 'Edit Job')

@section('content')
    <section class="section" style="max-width:860px;margin:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;">
            <div>
                <h1>Edit job</h1>
                <p class="muted">Update job details before publishing or closing.</p>
            </div>
            <a class="chip" href="{{ route('employer.manage-jobs') }}">Back to listings</a>
        </div>

        <form method="POST" action="{{ route('employer.jobs.update', $job) }}" class="glass"
            style="margin-top:1.25rem;display:grid;gap:1rem;">
            @csrf
            @method('PUT')

            <div style="display:grid;gap:0.35rem;">
                <label for="title" style="font-weight:600;">Job title</label>
                <input id="title" name="title" type="text" required value="{{ old('title', $job->title) }}"
                    style="width:100%;padding:0.8rem;border-radius:0.8rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
            </div>

            <div style="display:grid;gap:0.35rem;">
                <label for="location" style="font-weight:600;">Location</label>
                <input id="location" name="location" type="text" value="{{ old('location', $job->location) }}"
                    style="width:100%;padding:0.8rem;border-radius:0.8rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
            </div>

            <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div style="display:grid;gap:0.35rem;">
                    <label for="employment_type" style="font-weight:600;">Employment type</label>
                    <input id="employment_type" name="employment_type" type="text"
                        value="{{ old('employment_type', $job->employment_type) }}"
                        placeholder="Full-time, Contract, etc."
                        style="width:100%;padding:0.8rem;border-radius:0.8rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                </div>

                <div style="display:grid;gap:0.35rem;">
                    <label for="work_setup" style="font-weight:600;">Work setup</label>
                    <select id="work_setup" name="work_setup"
                        style="width:100%;padding:0.8rem;border-radius:0.8rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                        <option value="" @selected(! old('work_setup', $job->work_setup))>Select work setup</option>
                        <option value="onsite" @selected(old('work_setup', $job->work_setup) === 'onsite')>Onsite</option>
                        <option value="remote" @selected(old('work_setup', $job->work_setup) === 'remote')>Remote</option>
                        <option value="hybrid" @selected(old('work_setup', $job->work_setup) === 'hybrid')>Hybrid</option>
                    </select>
                </div>
            </div>

            <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div style="display:grid;gap:0.35rem;">
                    <label for="status" style="font-weight:600;">Status</label>
                    <select id="status" name="status"
                        style="width:100%;padding:0.8rem;border-radius:0.8rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                        @foreach ([
        'open' => 'Open',
        'draft' => 'Draft',
        'active' => 'Active',
        'published' => 'Published',
        'paused' => 'Paused',
        'closed' => 'Closed',
    ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $job->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display:grid;gap:0.35rem;">
                    <label for="posted_date" style="font-weight:600;">Posted date</label>
                    <input id="posted_date" name="posted_date" type="date"
                        value="{{ old('posted_date', optional($job->posted_date ?? $job->created_at)->format('Y-m-d')) }}"
                        style="width:100%;padding:0.8rem;border-radius:0.8rem;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;">
                </div>
            </div>

            @if ($errors->any())
                <div class="glass" style="background:rgba(239,68,68,0.08);border-color:rgba(239,68,68,0.25);">
                    <ul style="margin:0;padding-left:1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                <button type="submit" class="primary-btn">Save changes</button>
                <a href="{{ route('employer.manage-jobs') }}" class="chip"
                    style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">
                    Cancel
                </a>
            </div>
        </form>
    </section>
@endsection
