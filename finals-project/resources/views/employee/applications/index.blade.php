@extends('layouts.jobbridge')

@section('title', 'My Applications')

@section('content')
    <section class="section">
        <h1>My applications</h1>
        <p class="muted">Track your applications and their status.</p>

        @if (session('success'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('error') }}</p>
            </div>
        @endif

        <div class="glass" style="margin-top:1rem;padding:1.25rem;border-radius:18px;">
            @if ($applications->isEmpty())
                <p class="muted" style="margin:0;">You have not applied to any jobs yet.</p>
            @else
                <div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0.75rem;padding-bottom:0.5rem;border-bottom:1px solid rgba(148,163,184,0.18);font-weight:700;color:#94a3b8;font-size:0.9rem;">
                    <span>Role</span>
                    <span>Company</span>
                    <span>Status</span>
                    <span>Applied on</span>
                    <span>Contract</span>
                </div>

                <div style="display:flex;flex-direction:column;gap:0.75rem;margin-top:0.75rem;">
                    @foreach ($applications as $application)
                        <div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0.75rem;align-items:center;padding:0.75rem 0;border-bottom:1px solid rgba(148,163,184,0.12);">
                            <span style="color:#e2e8f0;">{{ $application->job->title ?? 'Job' }}</span>
                            <span class="muted">{{ $application->job->employer->company_name ?? 'Company' }}</span>
                            <span>
                                <span class="chip" style="background:rgba(148,163,184,0.12);color:#fcd34d;">
                                    {{ ucfirst($application->status ?? 'pending') }}
                                </span>
                            </span>
                            <span class="muted">{{ optional($application->created_at)->format('M d, Y') }}</span>
                            <span>
                                @if ($application->contract)
                                    <a class="chip" href="{{ route('employee.contracts') }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">View contract</a>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
