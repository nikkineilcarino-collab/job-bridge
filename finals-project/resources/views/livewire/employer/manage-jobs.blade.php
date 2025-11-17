<div>
    <div class="section" style="margin:0;padding:0;">
        <h1>Manage job listings</h1>
        <p class="muted">Filter and action on every requisition.</p>
    </div>

    <div style="margin-bottom:1rem;">
        <label>Status filter</label>
        <select wire:model.live="statusFilter"
            style="margin-left:0.5rem;padding:0.4rem 0.8rem;border-radius:0.65rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            <option value="">All</option>
            <option value="open">Open</option>
            <option value="draft">Draft</option>
            <option value="closed">Closed</option>
        </select>
    </div>

    <div class="glass" style="padding:1.25rem;">
        <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
            <thead>
                <tr style="text-align:left;color:#94a3b8;">
                    <th style="padding-bottom:0.5rem;">Title</th>
                    <th>Status</th>
                    <th>Applicants</th>
                    <th>Posted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobs as $job)
                    <tr>
                        <td style="padding:0.6rem 0;">{{ $job->title }}</td>
                        <td>{{ ucfirst($job->status) }}</td>
                        <td>{{ $job->applications()->count() }}</td>
                        <td>{{ optional($job->posted_date)->format('M d, Y') }}</td>
                        <td style="display:flex;gap:0.35rem;">
                            <button wire:click="updateStatus({{ $job->id }}, 'open')" class="chip">Open</button>
                            <button wire:click="updateStatus({{ $job->id }}, 'closed')" class="chip">Close</button>
                            <a wire:navigate href="{{ route('employer.job-applicants', ['job' => $job->id]) }}" class="chip">View applicants</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:0.75rem 0;">No jobs yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:1rem;">
        {{ $jobs->links() }}
    </div>
</div>
