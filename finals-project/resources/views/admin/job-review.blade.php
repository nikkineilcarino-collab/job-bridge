@extends('layouts.jobbridge')

@section('title', 'Review Job Posting')

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        @if (session('status'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('status') }}</p>
            </div>
        @endif

        <div class="glass" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
            <div>
                <h1 style="margin:0;">{{ $job->title }}</h1>
                <p class="muted" style="margin:0.25rem 0;">{{ $job->employer->company_name ?? 'Company' }} • {{ $job->location ?? 'Location' }}</p>
                <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="chip" href="{{ route('jobs.live') }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Back to jobs</a>
                <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" onsubmit="return confirm('Remove this posting?');" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="chip" style="border:none;background:rgba(248,113,113,0.18);color:#fecdd3;cursor:pointer;">
                        Remove / Takedown
                    </button>
                </form>
            </div>
        </div>

        <article class="glass" style="margin-bottom:1rem;">
            <h2 style="margin-top:0;">Description</h2>
            <p class="muted">{{ $job->description }}</p>

            @if ($job->requirements)
                <h3>Requirements</h3>
                <p class="muted">{{ $job->requirements }}</p>
            @endif

            @if ($job->skills?->count())
                <div style="margin-top:1rem;display:flex;gap:0.5rem;flex-wrap:wrap;">
                    @foreach ($job->skills as $skill)
                        <span class="chip">{{ $skill->name }}</span>
                    @endforeach
                </div>
            @endif
        </article>
    </section>
@endsection
