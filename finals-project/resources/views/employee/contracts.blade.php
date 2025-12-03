@extends('layouts.jobbridge')

@section('title', 'Contracts')

@section('content')
    <section class="section">
        <h1>Contracts & engagements</h1>
        <p class="muted">Track active and completed work.</p>

        <div class="glass" style="margin-top:1rem;padding:1.25rem;border-radius:18px;">
            @forelse ($contracts as $contract)
                <div style="padding:1rem 0;border-bottom:1px solid rgba(148,163,184,0.18);">
                    <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:flex-start;">
                        <div>
                            <p style="margin:0;font-weight:700;color:#e2e8f0;">{{ $contract->role_title ?? $contract->job->title ?? 'Contract' }}</p>
                            <p class="muted" style="margin:0.25rem 0 0;">{{ $contract->job->employer->company_name ?? 'Company' }}</p>
                        </div>
                        <span class="chip" style="background:rgba(148,163,184,0.12);color:#fcd34d;">
                            {{ ucfirst($contract->status ?? 'draft') }}
                        </span>
                    </div>

                    <div style="display:flex;gap:1.25rem;flex-wrap:wrap;margin-top:0.75rem;color:#cbd5f5;font-size:0.95rem;">
                        <span>Salary: {{ $contract->rate ?? ($contract->job->salary_range ?? '—') }}</span>
                        <span>Start: {{ optional($contract->start_date)->format('M d, Y') ?? '—' }}</span>
                        <span>End: {{ optional($contract->end_date)->format('M d, Y') ?? '—' }}</span>
                    </div>

                    @if ($contract->notes)
                        <p class="muted" style="margin:0.5rem 0 0;">Notes: {{ $contract->notes }}</p>
                    @endif
                </div>
            @empty
                <p class="muted" style="margin:0;">No contracts yet.</p>
            @endforelse
        </div>
    </section>
@endsection
