<div>
    <div>
        <h1>Pending employer verifications</h1>
        <p class="muted">Review documentation and approve or reject companies.</p>
    </div>

    <div class="grid" style="gap:1rem;">
        @forelse ($pendingEmployers as $employer)
            <article class="glass" style="padding:1rem;border-radius:0.85rem;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <h3 style="margin:0;">{{ $employer->company_name ?? $employer->user?->name }}</h3>
                    <p class="muted" style="margin:0.25rem 0 0;">{{ $employer->user?->email }}</p>
                    <p class="muted" style="margin:0.25rem 0 0;">Requested: {{ optional($employer->created_at)->toFormattedDateString() }}</p>
                </div>
                <div style="display:flex;gap:0.5rem;">
                    <button class="chip" wire:click="viewDocuments({{ $employer->id }})">View documents</button>
                </div>
            </article>
        @empty
            <p class="muted">No pending requests.</p>
        @endforelse
    </div>

    @if ($showModal && $activeEmployerId)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.75);display:flex;align-items:center;justify-content:center;z-index:70;">
            @php($employer = $pendingEmployers->firstWhere('id', $activeEmployerId))
            <div class="glass" style="width:100%;max-width:520px;padding:1.5rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="margin:0;">{{ $employer->company_name ?? $employer->user?->name }}</h2>
                    <button wire:click="closeModal" style="border:none;background:transparent;color:#fff;font-size:1.4rem;">×</button>
                </div>
                <p class="muted">Placeholder for uploaded documents.</p>
                <textarea wire:model.defer="notes" rows="3" placeholder="Admin notes"
                    style="width:100%;margin:1rem 0;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
                <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                    <button class="chip" style="background:rgba(248,113,113,0.2);" wire:click="reject({{ $employer->id }})">Reject</button>
                    <button class="chip" style="background:rgba(34,197,94,0.2);" wire:click="approve({{ $employer->id }})">Approve</button>
                </div>
            </div>
        </div>
    @endif
</div>
