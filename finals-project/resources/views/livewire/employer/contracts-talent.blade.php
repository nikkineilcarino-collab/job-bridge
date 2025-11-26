<div class="glass" style="padding:1.25rem;">
    <div class="section" style="margin:0;padding:0;">
        <h1>Contracts & talent</h1>
        <p class="muted">Manage ongoing engagements.</p>
    </div>

    <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
        <thead>
            <tr style="text-align:left;color:#94a3b8;">
                <th style="padding-bottom:0.5rem;">Candidate</th>
                <th>Role</th>
                <th>Dates</th>
                <th>Rate</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($contracts as $contract)
                <tr>
                    <td style="padding:0.65rem 0;">{{ $contract->applicant?->user?->name }}</td>
                    <td>{{ $contract->role_title ?? $contract->job?->title }}</td>
                    <td>
                        {{ optional($contract->start_date)->format('M d, Y') ?? 'TBD' }} –
                        {{ $contract->end_date ? $contract->end_date->format('M d, Y') : 'Present' }}
                    </td>
                    <td>{{ $contract->rate ?? 'TBD' }}</td>
                    <td>{{ ucfirst($contract->status) }}</td>
                    <td style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                        <button class="chip" wire:click="viewContract({{ $contract->id }})">View</button>
                        <button class="chip" wire:click="openExtend({{ $contract->id }})">Extend</button>
                        <button class="chip" style="background:rgba(248,113,113,0.2);" wire:click="endContract({{ $contract->id }})">End</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:1rem 0;">No contracts yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($showFormModal && $currentContract)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:70;">
            <div class="glass" style="width:100%;max-width:520px;padding:1.25rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="margin:0;">Edit contract</h2>
                    <button wire:click="$set('showFormModal', false)" style="border:none;background:transparent;color:#fff;font-size:1.4rem;">&times;</button>
                </div>

                <form wire:submit.prevent="saveContract" style="display:grid;gap:0.75rem;margin-top:1rem;">
                    <label>
                        Role title
                        <input type="text" wire:model.defer="form.role_title" style="width:100%;padding:0.6rem;margin-top:0.3rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                    </label>
                    <label>
                        Company name
                        <input type="text" wire:model.defer="form.company_name" style="width:100%;padding:0.6rem;margin-top:0.3rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                    </label>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:0.75rem;">
                        <label>Start date
                            <input type="date" wire:model.defer="form.start_date" style="width:100%;padding:0.6rem;margin-top:0.3rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                        </label>
                        <label>End date
                            <input type="date" wire:model.defer="form.end_date" style="width:100%;padding:0.6rem;margin-top:0.3rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                        </label>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:0.75rem;">
                        <label>Rate
                            <input type="text" wire:model.defer="form.rate" style="width:100%;padding:0.6rem;margin-top:0.3rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                        </label>
                        <label>Rate type
                            <input type="text" wire:model.defer="form.rate_type" style="width:100%;padding:0.6rem;margin-top:0.3rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                        </label>
                    </div>
                    <label>Status
                        <span class="bridge-select-wrapper" style="width:100%;margin-top:0.3rem;">
                            <select wire:model.defer="form.status" class="bridge-select">
                                <option value="active">Active</option>
                                <option value="ended">Ended</option>
                            </select>
                        </span>
                    </label>
                    <label>Notes
                        <textarea wire:model.defer="form.notes" rows="3" style="width:100%;padding:0.6rem;margin-top:0.3rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
                    </label>

                    <div style="display:flex;justify-content:flex-end;gap:0.5rem;">
                        <button type="button" class="chip" style="background:rgba(148,163,184,0.2);" wire:click="$set('showFormModal', false)">Cancel</button>
                        <button type="submit" class="chip" style="background:linear-gradient(90deg,#3a86ff,#8257e5);border:none;">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showExtendModal && $currentContract)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:70;">
            <div class="glass" style="width:100%;max-width:360px;padding:1rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="margin:0;">Extend contract</h2>
                    <button wire:click="$set('showExtendModal', false)" style="border:none;background:transparent;color:#fff;font-size:1.4rem;">&times;</button>
                </div>
                <p class="muted" style="margin-top:0.5rem;">Select a new end date for {{ $currentContract->applicant?->user?->name }}.</p>
                <form wire:submit.prevent="extendContract" style="display:grid;gap:0.75rem;margin-top:1rem;">
                    <input type="date" wire:model.defer="extendEndDate" style="padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                    <div style="display:flex;gap:0.5rem;justify-content:flex-end;">
                        <button type="button" class="chip" style="background:rgba(148,163,184,0.2);" wire:click="$set('showExtendModal', false)">Cancel</button>
                        <button type="submit" class="chip" style="background:linear-gradient(90deg,#3a86ff,#8257e5);border:none;">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
