<div class="section" style="display:flex;flex-direction:column;gap:1.5rem;" wire:poll.20s>
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h1 style="margin:0;">Live jobs</h1>
            <p class="muted" style="margin:0;">Fresh openings from verified employers.</p>
        </div>
        <input type="text" wire:model.live.debounce.400ms="keyword" placeholder="Search roles"
            style="flex:1;min-width:200px;padding:0.65rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        <input type="text" wire:model.live.debounce.400ms="location" placeholder="Location"
            style="width:170px;padding:0.65rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        <select wire:model.live="type"
            style="width:150px;padding:0.65rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            <option value="">Any type</option>
            <option value="full_time">Full time</option>
            <option value="part_time">Part time</option>
            <option value="contract">Contract</option>
        </select>
        <select wire:model.live="mode"
            style="width:150px;padding:0.65rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            <option value="">Any mode</option>
            <option value="onsite">On-site</option>
            <option value="remote">Remote</option>
            <option value="hybrid">Hybrid</option>
        </select>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
        @forelse ($jobs as $job)
            <article class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:0.6rem;">
                <div>
                    <h3 style="margin:0;">{{ $job->title }}</h3>
                    <p class="muted" style="margin:0.3rem 0 0;">{{ $job->employer?->company_name ?? $job->employer?->user?->name }}</p>
                </div>
                <p class="muted" style="margin:0;">{{ $job->location }} &bull; {{ ucfirst(str_replace('_', ' ', $job->employment_type)) }}</p>
                <p>{{ \Illuminate\Support\Str::limit($job->description, 140) }}</p>
                <div style="display:flex;gap:0.45rem;flex-wrap:wrap;">
                    <span class="chip">{{ ucfirst($job->work_setup ?? 'remote') }}</span>
                    @if ($job->salary_range)
                        <span class="chip">{{ $job->salary_range }}</span>
                    @endif
                    <span class="chip">Posted {{ optional($job->created_at)->diffForHumans() }}</span>
                </div>
                <a href="#" class="chip" style="align-self:flex-start;">Apply on JobBridge</a>
            </article>
        @empty
            <p class="muted">No live jobs match your filters yet.</p>
        @endforelse
    </div>

    <div>
        {{ $jobs->links() }}
    </div>
</div>
