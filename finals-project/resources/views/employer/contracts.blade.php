@extends('layouts.jobbridge')

@section('title', 'Contracts')

@section('content')
    <section class="section">
        <h1>Contracts</h1>
        <p class="muted">Monitor ongoing agreements.</p>

        <div class="glass" style="margin-top:1.25rem;padding:1.25rem;border-radius:18px;">
            @forelse ($contracts as $contract)
                <div style="padding:1rem 0;border-bottom:1px solid rgba(148,163,184,0.18);">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;flex-wrap:wrap;">
                        <div>
                            <p style="margin:0;font-weight:700;color:#e2e8f0;">
                                {{ $contract->role_title ?? $contract->job->title ?? 'Contract' }}
                            </p>
                            <p class="muted" style="margin:0.25rem 0 0;">
                                Applicant: {{ $contract->applicant->user->name ?? '—' }}
                                @if ($contract->job)
                                    <span style="margin-left:0.75rem;">Job: {{ $contract->job->title }}</span>
                                @endif
                            </p>
                        </div>
                        <span class="chip" style="background:rgba(148,163,184,0.12);color:#fcd34d;">
                            {{ ucfirst($contract->status ?? 'draft') }}
                        </span>
                    </div>

                    <div style="display:flex;gap:1.25rem;flex-wrap:wrap;margin-top:0.75rem;color:#cbd5f5;font-size:0.95rem;">
                        <span>Rate: {{ $contract->rate ?? '—' }} {{ $contract->rate_type ? '(' . $contract->rate_type . ')' : '' }}</span>
                        <span>Start: {{ optional($contract->start_date)->format('M d, Y') ?? '—' }}</span>
                        <span>End: {{ optional($contract->end_date)->format('M d, Y') ?? '—' }}</span>
                    </div>

                    @if ($contract->notes)
                        <p class="muted" style="margin:0.5rem 0 0;">Notes: {{ $contract->notes }}</p>
                    @endif

                    <div style="margin-top:0.75rem;display:flex;gap:0.5rem;flex-wrap:wrap;">
                        <a class="chip" href="{{ route('employer.contracts.edit', $contract) }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Edit contract</a>
                    </div>
                </div>
            @empty
                <p class="muted" style="margin:0;text-align:center;">No contracts yet.</p>
            @endforelse
        </div>
    </section>
@endsection
