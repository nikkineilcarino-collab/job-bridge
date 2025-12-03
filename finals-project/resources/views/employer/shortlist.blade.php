@extends('layouts.jobbridge')

@section('title', 'Shortlist')

@section('content')
    @php use Illuminate\Support\Str; @endphp

    <section class="section">
        <h1>Shortlisted candidates</h1>
        <p class="muted">Candidates you’ve moved forward (accepted/next phase).</p>

        <div class="glass" style="margin-top:1.25rem;padding:1.25rem;border-radius:18px;">
            @if ($applications->isEmpty())
                <div style="padding:1rem 0;text-align:center;">
                    <p class="muted" style="margin:0;">No shortlisted candidates yet.</p>
                </div>
            @else
                <div
                    style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:0.75rem;align-items:center;padding:0.35rem 0;border-bottom:1px solid rgba(148,163,184,0.18);">
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Applicant</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Role</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Status</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Applied on</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Note</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Next step</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Messages</span>
                </div>

                @foreach ($applications as $application)
                    <div
                        style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:0.75rem;align-items:center;padding:0.75rem 0;border-bottom:1px solid rgba(148,163,184,0.12);transition:background 0.2s ease;"
                        onmouseover="this.style.background='rgba(255,255,255,0.03)'"
                        onmouseout="this.style.background='transparent'">
                        <span class="text-sm" style="color:#e2e8f0;">{{ $application->applicant->user->name ?? '—' }}</span>
                        <span class="text-sm muted">{{ $application->job->title ?? '—' }}</span>
                        <span class="text-sm">
                            <span class="chip" style="background:rgba(148,163,184,0.12);color:#fcd34d;">
                                {{ ucfirst($application->status ?? 'pending') }}
                            </span>
                        </span>
                        <span class="text-sm muted">{{ optional($application->created_at)->format('M d, Y') }}</span>
                        <span class="text-sm muted" style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $application->employer_note ? Str::limit($application->employer_note, 70, '…') : '—' }}
                        </span>
                        <span class="text-sm muted">
                            {{ in_array($application->status, ['reviewed','interview']) ? 'Prepare interview' : 'Awaiting next step' }}
                        </span>
                        <span class="text-sm">
                            <a class="text-indigo-300 underline hover:text-indigo-200" href="{{ route('employer.messages.show', $application) }}">
                                Open chat
                            </a>
                        </span>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
@endsection
