@extends('layouts.jobbridge')

@section('title', 'Manage Jobs')

@section('content')
    <section class="section">
        <h1>Manage jobs</h1>
        <p class="muted">Recent postings from your company.</p>

        <form method="GET" class="glass"
            style="display:flex;gap:1rem;align-items:flex-end;flex-wrap:wrap;margin-top:1rem;padding:1rem 1.25rem;">
            <div style="display:grid;gap:0.35rem;">
                <label for="status" style="font-weight:600;">Status filter</label>
                <span class="bridge-select-wrapper">
                    <select id="status" name="status" class="bridge-select" style="min-width:180px;">
                        @foreach (['' => 'All jobs', 'open' => 'Open', 'closed' => 'Closed', 'draft' => 'Draft'] as $value => $label)
                            <option value="{{ $value }}" @selected(($statusFilter ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </span>
            </div>

            <div style="display:grid;gap:0.35rem;">
                <label for="sort" style="font-weight:600;">Sort by</label>
                <span class="bridge-select-wrapper">
                    <select id="sort" name="sort" class="bridge-select" style="min-width:180px;">
                        @foreach (['newest' => 'Newest first', 'most-applicants' => 'Most applicants', 'oldest' => 'Oldest first'] as $value => $label)
                            <option value="{{ $value }}" @selected(($sort ?? 'newest') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </span>
            </div>

            <button type="submit" class="primary-btn" style="align-self:flex-end;">Apply</button>
            <a href="{{ route('employer.manage-jobs') }}" class="chip"
                style="align-self:flex-end;background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Reset</a>
        </form>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;margin-top:1.5rem;">
            @forelse ($jobs as $job)
                @php
                    $posted = optional($job->posted_date ?? $job->created_at)?->format('M d, Y');
                @endphp
                <article class="glass" style="display:flex;flex-direction:column;gap:0.75rem;">
                    <div style="display:flex;justify-content:space-between;gap:1rem;align-items:flex-start;">
                        <div>
                            <h3 style="margin:0;">{{ $job->title }}</h3>
                            <p class="muted" style="margin:0.35rem 0 0.35rem;">
                                {{ $job->location ?? 'Location not set' }}
                                @if ($job->employment_type || $job->work_setup)
                                    • {{ $job->employment_type ?? 'Employment type' }}
                                    @if ($job->work_setup)
                                        • {{ ucfirst($job->work_setup) }}
                                    @endif
                                @endif
                            </p>
                        </div>
                        <span class="chip">{{ ucfirst($job->status ?? 'open') }}</span>
                    </div>

                    <div style="display:flex;gap:1rem;flex-wrap:wrap;font-size:0.95rem;color:#cbd5f5;">
                        <span>Posted: {{ $posted ?? '—' }}</span>
                        <span>Applicants: {{ $job->applications_count }}</span>
                    </div>

                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                        <a class="chip" href="{{ route('employer.job-applicants', ['job_id' => $job->id]) }}">View applicants</a>
                        <a class="chip" href="{{ route('employer.edit-job', $job) }}">Edit</a>

                        @if (($job->status ?? '') !== 'closed')
                            <form method="POST" action="{{ route('employer.jobs.close', $job) }}"
                                onsubmit="return confirm('Mark this job as closed?');" style="margin:0;">
                                @csrf
                                <button type="submit" class="chip" style="cursor:pointer;border:none;background:rgba(255,255,255,0.08);">
                                    Close job
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}"
                            onsubmit="return confirm('Delete this job? This cannot be undone.');" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="chip" style="cursor:pointer;border:none;background:rgba(239,68,68,0.12);color:#fecdd3;">
                                Delete
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="glass" style="padding:1.5rem;">
                    <p class="muted" style="margin:0 0 0.75rem;">You have no job postings yet.</p>
                    <a class="primary-btn" href="{{ route('employer.post-job') }}">Post your first job</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
