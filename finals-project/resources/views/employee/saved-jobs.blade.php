@extends('layouts.jobbridge')

@section('title', 'Saved Jobs')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <section class="section">
        <h1>Saved jobs</h1>
        <p class="muted">Review roles you bookmarked.</p>

        @if (session('success'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;">
            @forelse ($savedJobs as $job)
                @php
                    $application = $job->applications->first() ?? null;
                @endphp
                <article class="glass">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">
                        <h3 style="margin:0;">{{ $job->title }}</h3>
                        <form method="POST" action="{{ route('employee.saved-jobs.destroy', $job->id) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-1 rounded-full text-sm font-medium" style="border:none;background:rgba(255,255,255,0.08);color:#e2e8f0;cursor:pointer;">
                                Remove job
                            </button>
                        </form>
                    </div>
                    <p class="muted" style="margin:0.25rem 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
                    <p class="muted" style="margin:0;">{{ $job->location ?? 'Remote / Hybrid' }}</p>
                    <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
                    <p style="font-size:0.95rem;margin-top:0.75rem;">{{ Str::limit($job->description ?? 'Saved job description coming soon.', 120) }}</p>

                    @if ($application)
                        <p class="muted" style="margin:0.35rem 0 0;">Status: <span class="chip">{{ ucfirst($application->status) }}</span></p>
                        <a class="chip" href="{{ route('employee.applications') }}">Check updates</a>
                    @else
                        <form method="POST" action="{{ route('applications.store') }}" style="margin-top:0.5rem;">
                            @csrf
                            <input type="hidden" name="job_id" value="{{ $job->id }}">
                            {{-- TODO: if ApplicationController@store resolves applicant_id from auth, remove this hidden field --}}
                            @if (isset($applicant) && $applicant)
                                <input type="hidden" name="applicant_id" value="{{ $applicant->id }}">
                            @endif
                            <button type="submit" class="chip" style="border:none;background:rgba(255,255,255,0.08);cursor:pointer;">Apply</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="glass">
                    <p class="muted" style="margin:0;">You have no saved jobs yet.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
