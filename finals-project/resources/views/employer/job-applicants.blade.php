@extends('layouts.jobbridge')

@section('title', 'Job Applicants')

@section('content')
    @php use Illuminate\Support\Str; @endphp

    <section class="section">
        <h1>Job applicants</h1>
        <p class="muted">Recent applications.</p>

        <div class="glass" style="margin-top:1.25rem;padding:1.25rem;border-radius:18px;">
            <div
                style="display:grid;grid-template-columns:repeat(8,minmax(0,1fr));gap:0.75rem;align-items:center;padding:0.35rem 0;border-bottom:1px solid rgba(148,163,184,0.18);">
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Applicant</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Role</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Status</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Applied on</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Cover letter</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">CV / Resume</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Portfolio</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Note to employer</span>
                <span class="muted" style="font-weight:700;font-size:0.8rem;">Messages</span>
            </div>

            @forelse ($applications as $application)
                <div
                    style="display:grid;grid-template-columns:repeat(8,minmax(0,1fr));gap:0.75rem;align-items:center;padding:0.75rem 0;border-bottom:1px solid rgba(148,163,184,0.12);transition:background 0.2s ease;"
                    onmouseover="this.style.background='rgba(255,255,255,0.03)'"
                    onmouseout="this.style.background='transparent'">
                    <span class="text-sm" style="color:#e2e8f0;">{{ $application->applicant->user->name ?? '—' }}</span>
                    <span class="text-sm muted">{{ $application->job->title ?? '—' }}</span>
                    <span class="text-sm" style="display:flex;flex-direction:column;gap:0.4rem;">
                        <span class="chip" style="background:rgba(148,163,184,0.12);color:#fcd34d;">
                            {{ ucfirst($application->status ?? 'pending') }}
                        </span>
                        <form method="POST" action="{{ route('employer.job-applicants.update', $application) }}" style="margin:0;display:flex;gap:0.35rem;flex-wrap:wrap;align-items:center;">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="bridge-select" style="min-width:150px;background:rgba(12,18,35,0.9);color:#e2e8f0;border:1px solid rgba(148,163,184,0.5);border-radius:0.75rem;padding:0.35rem 0.6rem;">
                                <option value="pending" @selected($application->status === 'pending')>Pending</option>
                                <option value="shortlisted" @selected($application->status === 'shortlisted')>Shortlisted</option>
                                <option value="hired" @selected($application->status === 'hired')>Hire now</option>
                                <option value="rejected" @selected($application->status === 'rejected')>Reject</option>
                            </select>
                            <button type="submit" class="chip" style="cursor:pointer;border:none;background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">
                                Update
                            </button>
                        </form>
                    </span>
                    <span class="text-sm muted">{{ optional($application->created_at)->format('M d, Y') }}</span>
                    <span class="text-sm muted" style="max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $application->cover_letter ? Str::limit($application->cover_letter, 70, '…') : '—' }}
                    </span>
                    <span class="text-sm">
                        @if ($application->resume_path)
                            <a href="{{ asset('storage/'.$application->resume_path) }}" target="_blank" class="text-indigo-300 underline hover:text-indigo-200">Show resume</a>
                        @else
                            <span class="muted">—</span>
                        @endif
                    </span>
                    <span class="text-sm">
                        @if ($application->portfolio_url)
                            <a href="{{ $application->portfolio_url }}" target="_blank" class="text-indigo-300 underline hover:text-indigo-200">View link</a>
                        @else
                            <span class="muted">—</span>
                        @endif
                    </span>
                    <span class="text-sm muted" style="max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $application->employer_note ? Str::limit($application->employer_note, 70, '…') : '—' }}
                    </span>
                    <span class="text-sm">
                        <a class="text-indigo-300 underline hover:text-indigo-200" href="{{ route('employer.messages.show', $application) }}">
                            Open chat
                        </a>
                    </span>
                </div>
            @empty
                <div style="padding:1rem 0;text-align:center;">
                    <p class="muted" style="margin:0;">No applicants yet.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
