@extends('layouts.jobbridge')

@section('title', 'Saved Jobs')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <section class="section">
        <h1>Saved jobs</h1>
        <p class="muted">Review roles you bookmarked.</p>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;">
            @forelse ($savedJobs as $job)
                <article class="glass">
                    <h3 style="margin:0;">{{ $job->title }}</h3>
                    <p class="muted" style="margin:0.25rem 0 0.75rem;">{{ $job->location ?? 'Remote / Hybrid' }}</p>
                    <p style="font-size:0.95rem;">{{ Str::limit($job->description ?? 'Saved job description coming soon.', 120) }}</p>
                    <a class="chip" href="{{ route('jobs.live') }}">View details</a>
                </article>
            @empty
                <div class="glass">
                    <p class="muted" style="margin:0;">No saved jobs yet.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
