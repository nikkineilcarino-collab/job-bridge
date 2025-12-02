@extends('layouts.jobbridge')

@section('title', 'Shortlist')

@section('content')
    <section class="section">
        <h1>Shortlisted candidates</h1>
        <p class="muted">Review potential hires.</p>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
            @forelse ($applicants as $applicant)
                <article class="glass">
                    <h3 style="margin:0;">{{ $applicant->user->name ?? 'Candidate' }}</h3>
                    <p class="muted" style="margin:0.25rem 0;">{{ $applicant->location ?? 'Location not set' }}</p>
                    <p class="muted" style="margin:0;">Experience: {{ $applicant->experience_years ?? 0 }} yrs</p>
                </article>
            @empty
                <div class="glass">
                    <p class="muted" style="margin:0;">No shortlisted candidates yet.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
