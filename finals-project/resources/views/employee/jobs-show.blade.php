@extends('layouts.jobbridge')

@section('title', $job->title)

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        {{-- Flash status message --}}
        @if (session('status'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('status') }}</p>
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

        @php
            /** @var \App\Models\Job $job */
            $user = auth()->user();
            $applicant = $user?->applicant;
            $existingApplication = null;

            if ($applicant) {
                $existingApplication = $job->applications()
                    ->where('applicant_id', $applicant->id)
                    ->first();
            }
        @endphp

        <div class="glass" style="padding:1.5rem;">
            <h2 style="margin-top:0;">Apply to this job</h2>

            @if ($existingApplication)
                <p class="muted" style="margin:0 0 1rem;">
                    You already applied for this role on
                    <span style="font-weight:600;">
                        {{ optional($existingApplication->created_at)->format('M d, Y') }}
                    </span>.
                </p>
                <p class="muted" style="margin:0;">
                    Status:
                    <span class="chip">{{ ucfirst($existingApplication->status ?? 'pending') }}</span>
                </p>
            @else
                <form action="{{ route('employee.jobs.apply', $job) }}" method="POST" enctype="multipart/form-data" style="display:grid;gap:0.75rem;">
                    @csrf

                    <div>
                        <label for="cover_letter" style="display:block;margin-bottom:0.35rem;">Cover letter</label>
                        <textarea
                            id="cover_letter"
                            name="cover_letter"
                            rows="5"
                            style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;"
                        >{{ old('cover_letter') }}</textarea>
                        @error('cover_letter')
                            <p class="muted" style="color:#fca5a5;margin:0.25rem 0 0;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:grid;gap:0.75rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
                        <div>
                            <label for="portfolio_url" style="display:block;margin-bottom:0.35rem;">Portfolio / URL</label>
                            <input
                                type="url"
                                id="portfolio_url"
                                name="portfolio_url"
                                value="{{ old('portfolio_url') }}"
                                style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;"
                                placeholder="https://..."
                            >
                            @error('portfolio_url')
                                <p class="muted" style="color:#fca5a5;margin:0.25rem 0 0;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="employer_note" style="display:block;margin-bottom:0.35rem;">Note to employer (optional)</label>
                            <textarea
                                id="employer_note"
                                name="employer_note"
                                rows="3"
                                style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;"
                            >{{ old('employer_note') }}</textarea>
                            @error('employer_note')
                                <p class="muted" style="color:#fca5a5;margin:0.25rem 0 0;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="resume" style="display:block;margin-bottom:0.35rem;">CV or resume</label>
                            <input
                                type="file"
                                id="resume"
                                name="resume"
                                accept=".pdf,.doc,.docx"
                                style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;"
                            >
                            <p class="muted" style="margin:0.25rem 0 0;">Supported files: PDF and Word (max 5 MB).</p>
                            @error('resume')
                                <p class="muted" style="color:#fca5a5;margin:0.25rem 0 0;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="primary-btn" style="width:fit-content;">Submit application</button>
                </form>
            @endif
        </div>
    </section>
@endsection
