@extends('layouts.jobbridge')

@section('title', 'Browse Jobs')

@section('content')
    <section class="section">
        <h1>Browse jobs</h1>
        <p class="muted">Explore opportunities that match your profile.</p>

        @if ($jobs->isEmpty())
            <div class="glass">
                <p class="muted" style="margin:0;">No jobs available right now.</p>
            </div>
        @else
            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;">
                @foreach ($jobs as $job)
                    <article class="glass">
                        <h3 style="margin:0;">{{ $job->title }}</h3>
                        <p class="muted" style="margin:0.25rem 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
                        <p class="muted" style="margin:0;">{{ $job->location ?? 'Location not specified' }}</p>
                        <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
                        @if ($job->salary_range)
                            <p class="muted" style="margin:0;">Salary: {{ $job->salary_range }}</p>
                        @endif
                        @if ($job->posted_date)
                            <p class="muted" style="margin:0;">Posted: {{ \Illuminate\Support\Carbon::parse($job->posted_date)->toFormattedDateString() }}</p>
                        @endif
                        <p style="font-size:0.95rem;margin-top:0.75rem;">{{ \Illuminate\Support\Str::limit($job->description, 120) }}</p>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:0.75rem;gap:0.5rem;flex-wrap:wrap;">
                            @if (($job->status ?? 'open') !== 'open')
                                <span class="chip">{{ ucfirst($job->status) }}</span>
                            @endif
                            <a class="chip" href="{{ route('employee.jobs.show', $job->id) }}">Open</a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if (method_exists($jobs, 'hasPages') && $jobs->hasPages())
                <div class="section" style="margin-top:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                    <div class="muted">
                        Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} results
                    </div>
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                        @if ($jobs->onFirstPage())
                            <span class="chip" style="opacity:0.5;cursor:not-allowed;">Previous</span>
                        @else
                            <a class="chip" href="{{ $jobs->previousPageUrl() }}">Previous</a>
                        @endif

                        @if ($jobs->hasMorePages())
                            <a class="chip" href="{{ $jobs->nextPageUrl() }}">Next</a>
                        @else
                            <span class="chip" style="opacity:0.5;cursor:not-allowed;">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </section>
@endsection
