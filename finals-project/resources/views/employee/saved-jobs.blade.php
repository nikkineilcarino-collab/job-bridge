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

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
            @forelse ($savedJobs as $job)
                @php
                    $application = ($job->applications ?? collect())->first();
                @endphp
                <article class="glass" style="padding:1rem;border-radius:16px;display:flex;flex-direction:column;gap:0.6rem;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:0.5rem;">
                        <div>
                            <h3 style="margin:0;">{{ $job->title }}</h3>
                            <p class="muted" style="margin:0.2rem 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
                        </div>
                        <form method="POST" action="{{ route('employee.saved-jobs.destroy', $job->id) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="chip" style="cursor:pointer;border:none;background:rgba(255,255,255,0.08);">
                                Remove job
                            </button>
                        </form>
                    </div>
                    <p class="muted" style="margin:0;">{{ $job->location ?? 'Remote / Hybrid' }}</p>
                    <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
                    <p style="font-size:0.95rem;margin:0.35rem 0 0;">{{ Str::limit($job->description ?? 'Saved job description coming soon.', 120) }}</p>

                    @if ($application)
                        <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;margin-top:0.25rem;">
                            <span class="muted" style="margin:0;">Status:</span>
                            <span class="chip">{{ ucfirst($application->status) }}</span>
                            <a class="chip" href="{{ route('employee.applications') }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Check updates</a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('employee.jobs.apply', $job) }}" enctype="multipart/form-data" style="margin-top:0.25rem;">
                            @csrf
                            <input type="hidden" name="cover_letter" value="Applied from my saved jobs.">
                            <input type="hidden" name="return_to" value="{{ route('employee.saved-jobs') }}">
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
