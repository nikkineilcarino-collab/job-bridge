@extends('layouts.jobbridge')

@section('title', $job->title)

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        @if (session('success'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('success') }}</p>
            </div>
        @endif

        <article class="glass" style="margin-bottom:1rem;">
            <h1 style="margin:0;">{{ $job->title }}</h1>
            <p class="muted" style="margin:0.25rem 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
            <p class="muted" style="margin:0;">{{ $job->location ?? 'Location not specified' }}</p>
            <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
            @if ($job->salary_range)
                <p class="muted" style="margin:0;">Salary: {{ $job->salary_range }}</p>
            @endif
            @if ($job->posted_date)
                <p class="muted" style="margin:0;">Posted: {{ \Illuminate\Support\Carbon::parse($job->posted_date)->toFormattedDateString() }}</p>
            @endif

            <div style="margin-top:1rem;">
                <h3>Description</h3>
                <p class="muted">{{ $job->description }}</p>
            </div>

            @if ($job->requirements)
                <div style="margin-top:1rem;">
                    <h3>Requirements</h3>
                    <p class="muted">{{ $job->requirements }}</p>
                </div>
            @endif

            @if ($job->skills?->count())
                <div style="margin-top:1rem;display:flex;gap:0.5rem;flex-wrap:wrap;">
                    @foreach ($job->skills as $skill)
                        <span class="chip">{{ $skill->name }}</span>
                    @endforeach
                </div>
            @endif
        </article>

        <article class="glass">
            <h2 style="margin-top:0;">Apply to this job</h2>
            <form method="POST" action="{{ route('applications.store') }}" style="display:grid;gap:0.75rem;">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <div>
                    <label for="cover_letter" style="display:block;margin-bottom:0.35rem;">Cover letter (optional)</label>
                    <textarea id="cover_letter" name="cover_letter" rows="4" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;"></textarea>
                </div>
                <button type="submit" class="primary-btn" style="width:fit-content;">Submit application</button>
            </form>
        </article>
    </section>
@endsection
