<div class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h1 style="margin:0;">Job moderation</h1>
            <p class="muted" style="margin:0;">Approve, reject, or unpublish postings.</p>
        </div>
        <select wire:model.live="filter"
            style="padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            <option value="active">Active</option>
            <option value="draft">Draft</option>
            <option value="closed">Closed</option>
            <option value="flagged">Flagged</option>
        </select>
    </div>

    <div class="table-responsive">
        <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
            <thead>
                <tr style="text-align:left;color:#94a3b8;">
                    <th style="padding-bottom:0.5rem;">Title</th>
                    <th>Company</th>
                    <th>Status</th>
                    <th>Posted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobs as $job)
                    <tr>
                        <td style="padding:0.6rem 0;">{{ $job->title }}</td>
                        <td>{{ $job->employer?->company_name }}</td>
                        <td>{{ ucfirst($job->status) }}</td>
                        <td>{{ optional($job->posted_date)->toFormattedDateString() }}</td>
                        <td style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                            <button class="chip" wire:click="openJob({{ $job->id }})">View</button>
                            <button class="chip" wire:click="approveJob({{ $job->id }})">Approve</button>
                            <button class="chip" wire:click="rejectJob({{ $job->id }})">Reject</button>
                            <button class="chip" wire:click="unpublishJob({{ $job->id }})">Unpublish</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:1rem 0;">No jobs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $jobs->links() }}

    @if ($showModal && $selectedJob)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.7);display:flex;align-items:center;justify-content:center;z-index:70;">
            <div class="glass" style="width:100%;max-width:600px;padding:1.5rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="margin:0;">{{ $selectedJob->title }}</h2>
                    <button wire:click="closeModal" style="border:none;background:transparent;color:#fff;font-size:1.4rem;">×</button>
                </div>
                <p class="muted">{{ $selectedJob->employer?->company_name }}</p>
                <p>{{ $selectedJob->description }}</p>
                <p><strong>Requirements:</strong> {{ $selectedJob->requirements }}</p>
                <p><strong>Metadata:</strong> {{ json_encode($selectedJob->metadata) }}</p>
            </div>
        </div>
    @endif
</div>
