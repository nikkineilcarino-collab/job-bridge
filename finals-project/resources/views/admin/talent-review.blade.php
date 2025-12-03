@extends('layouts.jobbridge')

@section('title', 'Review Talent Profile')

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        @if (session('status'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('status') }}</p>
            </div>
        @endif

        <div class="glass" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
            <div>
                <h1 style="margin:0;">{{ $applicant->user?->name }}</h1>
                <p class="muted" style="margin:0.25rem 0;">{{ $applicant->headline ?? 'No headline' }}</p>
                <p class="muted" style="margin:0;">{{ $applicant->location ?? 'Location not specified' }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="chip" href="{{ route('talents') }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Back to talents</a>
                <form method="POST" action="{{ route('admin.talents.destroy', $applicant) }}" onsubmit="return confirm('Remove this talent profile?');" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="chip" style="border:none;background:rgba(248,113,113,0.18);color:#fecdd3;cursor:pointer;">
                        Remove / Takedown
                    </button>
                </form>
            </div>
        </div>

        <article class="glass" style="margin-bottom:1rem;display:grid;gap:0.75rem;">
            <h2 style="margin:0;">Profile</h2>
            <p class="muted" style="margin:0;">{{ $applicant->bio ?? ($applicant->user?->bio ?? 'No bio provided.') }}</p>

            @if ($applicant->skills?->count())
                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    @foreach ($applicant->skills as $skill)
                        <span class="chip">{{ $skill->name }}</span>
                    @endforeach
                </div>
            @endif

            @if ($applicant->resume_path)
                <a class="chip" href="{{ asset('storage/'.$applicant->resume_path) }}" target="_blank" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;width:max-content;">
                    View resume
                </a>
            @endif
        </article>
    </section>
@endsection
