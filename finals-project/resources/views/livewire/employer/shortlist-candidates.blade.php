<div class="glass" style="padding:1.25rem;display:grid;gap:1rem;">
    <div>
        <h1>Shortlist candidates</h1>
        <p class="muted">Review finalists grouped per role.</p>
    </div>

    @forelse ($groups as $jobTitle => $applications)
        <article class="glass" style="padding:1rem;">
            <h3 style="margin:0 0 0.5rem;">{{ $jobTitle }}</h3>
            <div style="display:flex;flex-direction:column;gap:0.65rem;">
                @foreach ($applications as $application)
                    <div class="glass" style="padding:0.75rem;border-radius:0.85rem;display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <p style="margin:0;font-weight:600;">{{ $application->applicant?->user?->name }}</p>
                            <p class="muted" style="margin:0.25rem 0 0;">Applied {{ optional($application->created_at)->diffForHumans() }}</p>
                        </div>
                        <div style="display:flex;gap:0.5rem;">
                            <button wire:click="moveToInterview({{ $application->id }})" class="chip">Move to interview</button>
                            <button wire:click="remove({{ $application->id }})" class="chip" style="background:rgba(248,113,113,0.2);">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>
    @empty
        <p class="muted">No shortlisted candidates yet.</p>
    @endforelse
</div>
