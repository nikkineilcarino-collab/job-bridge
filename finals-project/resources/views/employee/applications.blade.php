@extends('layouts.jobbridge')

@section('title', 'My Applications')

@section('content')
    <section class="section">
        <h1>My applications</h1>
        <p class="muted">Track the jobs you’ve applied to.</p>

        @if ($applications->isEmpty())
            <div class="glass">
                <p class="muted" style="margin:0;">You have no applications yet.</p>
            </div>
        @else
            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
                @foreach ($applications as $application)
                    <article class="glass">
                        <h3 style="margin:0;">{{ $application->job->title ?? 'Job title' }}</h3>
                        <p class="muted" style="margin:0.25rem 0;">{{ $application->job->employer->company_name ?? 'Company' }}</p>
                        <p class="muted" style="margin:0;">Status: <span class="chip">{{ ucfirst($application->status ?? 'pending') }}</span></p>
                        @if ($application->apply_date)
                            <p class="muted" style="margin:0;">Applied: {{ $application->apply_date->format('M d, Y') }}</p>
                        @endif
                        @if ($application->job->location ?? false)
                            <p class="muted" style="margin:0;">Location: {{ $application->job->location }}</p>
                        @endif
                        @if ($application->job->employment_type ?? false)
                            <p class="muted" style="margin:0;">Type: {{ ucfirst($application->job->employment_type) }}</p>
                        @endif
                    </article>
                @endforeach
            </div>

            <div style="margin-top:1.5rem;">
                {{ $applications->links() }}
            </div>
        @endif
    </section>
@endsection
