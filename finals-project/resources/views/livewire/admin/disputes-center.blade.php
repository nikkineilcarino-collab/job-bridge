<div class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h1 style="margin:0;">Disputes & reports</h1>
            <p class="muted" style="margin:0;">Track and resolve escalations from both sides of the marketplace.</p>
        </div>
        <select wire:model.live="statusFilter"
            style="padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            <option value="">All statuses</option>
            <option value="open">Open</option>
            <option value="investigating">In-review</option>
            <option value="resolved">Resolved</option>
            <option value="dismissed">Dismissed</option>
        </select>
    </div>

    <div class="table-responsive">
        <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
            <thead>
                <tr style="text-align:left;color:#94a3b8;">
                    <th style="padding-bottom:0.5rem;">Reporter</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($disputes as $dispute)
                    <tr>
                        <td style="padding:0.6rem 0;">{{ $dispute->reporter?->name ?? 'N/A' }}</td>
                        <td style="max-width:260px;">{{ \Illuminate\Support\Str::limit($dispute->description, 120) }}</td>
                        <td>{{ optional($dispute->created_at)->toFormattedDateString() }}</td>
                        <td>
                            <select wire:change="updateStatus({{ $dispute->id }}, $event.target.value)"
                                style="padding:0.35rem;border-radius:0.65rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                                @foreach (['open','investigating','resolved','dismissed'] as $status)
                                    <option value="{{ $status }}" @selected($dispute->status === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <textarea wire:model.defer="notes.{{ $dispute->id }}" rows="2"
                                style="width:100%;border-radius:0.65rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
                            <button class="chip" wire:click="saveNotes({{ $dispute->id }})" style="margin-top:0.35rem;">Save</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:1rem 0;">No disputes yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $disputes->links() }}
</div>
