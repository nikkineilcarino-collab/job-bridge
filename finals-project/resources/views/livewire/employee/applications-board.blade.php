<div wire:poll.30s="hydrateGroups">
    <div class="section" style="margin:0;padding:0;">
        <h1>My applications</h1>
        <p class="muted">Monitor each stage of your hiring pipeline and review timelines.</p>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));align-items:stretch;">
        @foreach ($groups as $status => $items)
            <article class="glass" style="padding:1rem;display:flex;flex-direction:column;gap:0.75rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h3 style="margin:0;">{{ ucfirst($status) }}</h3>
                    <span class="chip">{{ count($items) }}</span>
                </div>
                <div style="display:flex;flex-direction:column;gap:0.75rem;">
                    @forelse ($items as $application)
                        <div class="glass" style="padding:0.85rem;border-radius:1rem;">
                            <p style="margin:0;font-weight:600;">{{ $application->job?->title }}</p>
                            <p class="muted" style="margin:0.25rem 0;">{{ $application->job?->employer?->company_name }}</p>
                            <p class="muted" style="margin:0;font-size:0.85rem;">
                                Applied {{ optional($application->apply_date)->diffForHumans() ?? $application->created_at?->diffForHumans() }}
                            </p>
                            <button wire:click="viewDetails({{ $application->id }})"
                                style="margin-top:0.5rem;border:none;background:transparent;color:#60a5fa;cursor:pointer;">
                                View details &rarr;
                            </button>
                        </div>
                    @empty
                        <p class="muted">No records yet.</p>
                    @endforelse
                </div>
            </article>
        @endforeach
    </div>

    @if ($showDetails && $selectedApplication)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.65);display:flex;align-items:center;justify-content:center;z-index:60;">
            <div class="glass" style="width:100%;max-width:560px;padding:1.5rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <h2 style="margin:0;">{{ $selectedApplication->job?->title }}</h2>
                        <p class="muted" style="margin:0.25rem 0 0;">{{ $selectedApplication->job?->employer?->company_name }}</p>
                    </div>
                    <button wire:click="closeDetails"
                        style="border:none;background:transparent;color:#fff;font-size:1.35rem;cursor:pointer;">&times;</button>
                </div>

                <div style="margin-top:1.25rem;">
                    <h3 style="margin:0 0 0.5rem;">Timeline</h3>
                    <ul style="list-style:none;padding-left:0;display:grid;gap:0.65rem;">
                        <li>
                            <strong>Applied:</strong>
                            {{ optional($selectedApplication->apply_date ?? $selectedApplication->created_at)->format('M d, Y g:i A') }}
                        </li>
                        @foreach ($selectedApplication->interviews as $interview)
                            <li>
                                <strong>Interview:</strong> {{ $interview->scheduled_time?->format('M d, Y g:i A') }}
                                <span class="chip" style="margin-left:0.5rem;">{{ ucfirst($interview->mode ?? 'virtual') }}</span>
                            </li>
                        @endforeach
                        <li>
                            <strong>Status:</strong> {{ ucfirst($selectedApplication->status ?? 'pending') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    @endif
</div>
