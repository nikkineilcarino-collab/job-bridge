<div>
    <div class="section" style="margin:0;padding:0;">
        <h1>Contracts & engagements</h1>
        <p class="muted">Keep track of ongoing and previous engagements.</p>
    </div>

    <div class="glass" style="padding:1.25rem;">
        <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
            <thead>
                <tr style="text-align:left;color:#94a3b8;">
                    <th style="padding-bottom:0.5rem;">Role</th>
                    <th>Company</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Status</th>
                    <th>Rate</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contracts as $contract)
                    <tr>
                        <td style="padding:0.6rem 0;">{{ $contract->role_title ?? $contract->job?->title }}</td>
                        <td>{{ $contract->company_name ?? $contract->job?->employer?->company_name }}</td>
                        <td>{{ optional($contract->start_date)->format('M d, Y') ?? 'TBD' }}</td>
                        <td>{{ $contract->end_date ? $contract->end_date->format('M d, Y') : 'Present' }}</td>
                        <td>{{ ucfirst($contract->status) }}</td>
                        <td>{{ $contract->rate ?? 'TBD' }}</td>
                        <td>
                            <button class="chip" wire:click="viewContract({{ $contract->id }})" style="border:none;background:rgba(148,163,184,0.2);">View contract</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:1rem 0;">No contracts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showModal && $selectedContract)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.65);display:flex;align-items:center;justify-content:center;z-index:70;">
            <div class="glass" style="width:100%;max-width:420px;padding:1.25rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="margin:0;">Contract details</h2>
                    <button wire:click="closeModal" style="border:none;background:transparent;color:#fff;font-size:1.4rem;">&times;</button>
                </div>
                <div style="display:grid;gap:0.5rem;margin-top:1rem;font-size:0.95rem;">
                    <p><strong>Role:</strong> {{ $selectedContract->role_title ?? $selectedContract->job?->title }}</p>
                    <p><strong>Company:</strong> {{ $selectedContract->company_name ?? $selectedContract->job?->employer?->company_name }}</p>
                    <p><strong>Dates:</strong> {{ optional($selectedContract->start_date)->format('M d, Y') ?? 'TBD' }} –
                        {{ $selectedContract->end_date ? $selectedContract->end_date->format('M d, Y') : 'Present' }}</p>
                    <p><strong>Rate:</strong> {{ $selectedContract->rate ?? 'TBD' }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($selectedContract->status) }}</p>
                    <p><strong>Notes:</strong> {{ $selectedContract->notes ?: 'None' }}</p>
                </div>
            </div>
        </div>
    @endif
</div>
