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
                    style="display:grid;grid-template-columns:repeat(8,minmax(0,1fr));gap:0.75rem;align-items:center;padding:0.35rem 0;border-bottom:1px solid rgba(148,163,184,0.18);">
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Applicant</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Role</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Status</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Applied on</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Note</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Contract</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Messages</span>
                    <span class="muted" style="font-weight:700;font-size:0.8rem;">Actions</span>
                </div>

                @foreach ($applications as $application)
                    <div
                        style="display:grid;grid-template-columns:repeat(8,minmax(0,1fr));gap:0.75rem;align-items:center;padding:0.75rem 0;border-bottom:1px solid rgba(148,163,184,0.12);transition:background 0.2s ease;"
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
                        <span class="text-sm">
                            @php
                                $contract = $application->contract ?? null;
                            @endphp
                            @if ($contract)
                                <button class="chip" style="cursor:pointer;border:none;background:rgba(255,255,255,0.08);" onclick="openContractModal({{ $application->id }})">
                                    View contract
                                </button>
                            @else
                                <span class="muted">Awaiting contract</span>
                            @endif
                        </span>
                        <span class="text-sm">
                            <a class="text-indigo-300 underline hover:text-indigo-200" href="{{ route('employer.messages.show', $application) }}">
                                Open chat
                            </a>
                        </span>
                        <span class="text-sm" style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                            <form method="POST" action="{{ route('employer.job-applicants.update', $application) }}" style="margin:0;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="hired">
                                <button type="submit" class="chip" style="cursor:pointer;border:none;background:rgba(34,197,94,0.15);color:#bbf7d0;">
                                    Hire
                                </button>
                            </form>
                            <form method="POST" action="{{ route('employer.job-applicants.update', $application) }}" style="margin:0;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="chip" style="cursor:pointer;border:none;background:rgba(248,113,113,0.15);color:#fecdd3;">
                                    Reject
                                </button>
                            </form>
                        </span>
                    </div>

                    @if ($contract)
                        <div id="contract-modal-{{ $application->id }}" class="modal-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.65);backdrop-filter:blur(4px);justify-content:center;align-items:center;z-index:50;">
                            <div class="modal-box" style="background:#0f1a2f;padding:1.5rem;border-radius:1rem;width:90%;max-width:480px;animation:fadeIn 0.25s ease-out;">
                                <h3 style="margin:0 0 0.5rem;font-size:1.25rem;color:#e2e8f0;">{{ $application->job->title ?? 'Role' }}</h3>
                                <p class="muted" style="margin:0 0 1rem;">{{ $application->applicant->user->name ?? 'Candidate' }}</p>
                                <div style="display:grid;gap:0.5rem;font-size:0.95rem;color:#cbd5f5;">
                                    <span><strong>Company:</strong> {{ $application->job->employer->company_name ?? '—' }}</span>
                                    <span><strong>Role:</strong> {{ $contract->role_title ?? ($application->job->title ?? '—') }}</span>
                                    <span><strong>Salary:</strong> {{ $contract->rate ?? ($application->job->salary_range ?? '—') }}</span>
                                    <span><strong>Start date:</strong> {{ optional($contract->start_date)->format('M d, Y') ?? '—' }}</span>
                                    <span><strong>End date:</strong> {{ optional($contract->end_date)->format('M d, Y') ?? '—' }}</span>
                                    <span><strong>Status:</strong> {{ ucfirst($contract->status ?? 'draft') }}</span>
                                </div>
                                <div style="display:flex;justify-content:flex-end;gap:0.75rem;margin-top:1.25rem;">
                                    <button class="chip" style="cursor:pointer;border:none;background:rgba(255,255,255,0.08);" onclick="closeContractModal({{ $application->id }})">
                                        Close
                                    </button>
                                    <a class="chip" href="{{ route('employer.contracts') }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Edit contract</a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>
    </section>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <script>
        function openContractModal(id) {
            const modal = document.getElementById(`contract-modal-${id}`);
            if (modal) modal.style.display = 'flex';
        }
        function closeContractModal(id) {
            const modal = document.getElementById(`contract-modal-${id}`);
            if (modal) modal.style.display = 'none';
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="contract-modal-"]').forEach(modal => modal.style.display = 'none');
            }
        });
    </script>
@endsection
