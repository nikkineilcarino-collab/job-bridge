@extends('layouts.jobbridge')

@section('title', 'Manage Jobs')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <section class="section">
        <h1>Manage jobs</h1>
        <p class="muted">Recent postings from your company.</p>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;">
            @forelse ($jobs as $job)
                <article class="glass">
                    <h3 style="margin:0;">{{ $job->title }}</h3>
                    <p class="muted" style="margin:0.25rem 0 0.75rem;">{{ $job->location ?? 'Remote / Hybrid' }}</p>
                    <p style="font-size:0.95rem;">{{ Str::limit($job->description ?? 'Job description coming soon.', 120) }}</p>
                    <span class="chip">{{ ucfirst($job->status ?? 'open') }}</span>
                </article>
            @empty
                <div class="glass">
                    <p class="muted" style="margin:0;">No jobs yet.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
