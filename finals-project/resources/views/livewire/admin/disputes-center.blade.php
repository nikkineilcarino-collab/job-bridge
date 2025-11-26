<div class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h1 style="margin:0;">Disputes & reports</h1>
            <p class="muted" style="margin:0;">Track and resolve escalations from both sides of the marketplace.</p>
        </div>
        <div class="bridge-dropdown">
            <button type="button" class="chip bridge-dropdown-trigger" style="background:rgba(255,255,255,0.08);">
                {{ $statusFilter ? ucfirst($statusFilter) : 'All statuses' }}
            </button>
            <div class="bridge-dropdown-menu" style="min-width: 180px;">
                <button type="button" wire:click="setStatusFilter('')">All statuses</button>
                @foreach (['open','investigating','resolved','dismissed'] as $status)
                    <button type="button" wire:click="setStatusFilter('{{ $status }}')" @if($statusFilter===$status) style="background:rgba(255,255,255,0.08);" @endif>
                        {{ ucfirst($status) }}
                    </button>
                @endforeach
            </div>
        </div>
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
                            <div class="bridge-dropdown">
                                <button type="button" class="chip bridge-dropdown-trigger" style="background:rgba(255,255,255,0.08);">
                                    {{ ucfirst($dispute->status) }}
                                </button>
                                <div class="bridge-dropdown-menu" style="min-width:160px;">
                                    @foreach (['open','investigating','resolved','dismissed'] as $status)
                                        <button type="button" wire:click="updateStatus({{ $dispute->id }}, '{{ $status }}')" @if($dispute->status===$status) style="background:rgba(255,255,255,0.08);" @endif>
                                            {{ ucfirst($status) }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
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

    <div style="height:1px;background:rgba(148,163,184,0.2);margin:1.5rem 0;"></div>

    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h2 style="margin:0;">Support inbox</h2>
            <p class="muted" style="margin:0;">Messages sent from the Support contact form.</p>
        </div>
        <div class="bridge-dropdown">
            <button type="button" class="chip bridge-dropdown-trigger" style="background:rgba(255,255,255,0.08);">
                {{ $supportStatusFilter ? ucfirst($supportStatusFilter) : 'All statuses' }}
            </button>
            <div class="bridge-dropdown-menu" style="min-width: 180px;">
                <button type="button" wire:click="setSupportStatusFilter('')">All statuses</button>
                @foreach (['open','in-progress','resolved'] as $status)
                    <button type="button" wire:click="setSupportStatusFilter('{{ $status }}')" @if($supportStatusFilter===$status) style="background:rgba(255,255,255,0.08);" @endif>
                        {{ ucfirst($status) }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
            <thead>
                <tr style="text-align:left;color:#94a3b8;">
                    <th style="padding-bottom:0.5rem;">Reporter</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($supportMessages as $message)
                    <tr>
                        <td style="padding:0.6rem 0;">
                            {{ $message->name }}
                            @if ($message->user)
                                <div class="muted" style="font-size:0.85rem;">Linked account: {{ $message->user->name }}</div>
                            @endif
                        </td>
                        <td>{{ $message->email }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($message->subject, 40) }}</td>
                        <td style="max-width:260px;">{{ \Illuminate\Support\Str::limit($message->message, 120) }}</td>
                        <td>{{ optional($message->created_at)->toFormattedDateString() }}</td>
                        <td>
                            <div class="bridge-dropdown">
                                <button type="button" class="chip bridge-dropdown-trigger" style="background:rgba(255,255,255,0.08);">
                                    {{ ucfirst($message->status) }}
                                </button>
                                <div class="bridge-dropdown-menu" style="min-width:160px;">
                                    @foreach (['open','in-progress','resolved'] as $status)
                                        <button type="button" wire:click="updateSupportStatus({{ $message->id }}, '{{ $status }}')" @if($message->status===$status) style="background:rgba(255,255,255,0.08);" @endif>
                                            {{ ucfirst($status) }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </td>
                        <td>
                            <details>
                                <summary style="cursor:pointer;">View</summary>
                                <div style="margin-top:0.35rem;font-size:0.9rem;">{{ $message->message }}</div>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:1rem 0;">No support messages yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $supportMessages->links('pagination::default', ['pageName' => 'supportPage']) }}
</div>
