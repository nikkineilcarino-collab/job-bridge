<div>
    <div class="section" style="margin:0;padding:0;">
        <h1>Browse jobs</h1>
        <p class="muted">Search curated opportunities and apply without leaving the dashboard.</p>
    </div>

    <div class="glass" style="padding:1.25rem;display:grid;gap:1rem;">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;">
            <div>
                <label style="font-size:0.85rem;color:#a5b4fc;">Keyword</label>
                <input type="text" wire:model.live.debounce.400ms="keyword" placeholder="Search by role"
                    style="width:100%;padding:0.65rem;margin-top:0.35rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </div>
            <div>
                <label style="font-size:0.85rem;color:#a5b4fc;">Location</label>
                <input type="text" wire:model.live.debounce.400ms="location" placeholder="City or remote"
                    style="width:100%;padding:0.65rem;margin-top:0.35rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </div>
            <div>
                <label style="font-size:0.85rem;color:#a5b4fc;">Job type</label>
                <select wire:model.live="employmentType"
                    style="width:100%;padding:0.65rem;margin-top:0.35rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                    <option value="">Any</option>
                    <option value="full_time">Full time</option>
                    <option value="part_time">Part time</option>
                    <option value="contract">Contract</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
        @forelse ($jobs as $job)
            <article class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:0.5rem;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <div>
                        <h3 style="margin:0;">{{ $job->title }}</h3>
                        <p class="muted" style="margin:0;">{{ $job->employer?->company_name }} • {{ $job->location }}</p>
                    </div>
                    <button wire:click="toggleSaved({{ $job->id }})"
                        style="border:none;background:transparent;color:#fbbf24;cursor:pointer;">
                        {{ $savedJobIds->contains($job->id) ? '★' : '☆' }}
                    </button>
                </div>
                <p class="muted" style="margin:0.5rem 0;">{{ \Illuminate\Support\Str::limit($job->description, 120) }}</p>
                <div style="display:flex;flex-wrap:wrap;gap:0.45rem;">
                    <span class="chip">{{ ucfirst(str_replace('_', ' ', $job->employment_type)) }}</span>
                    <span class="chip">{{ ucfirst($job->work_setup ?? 'remote') }}</span>
                    <span class="chip">{{ $job->salary_range ?? 'Market rate' }}</span>
                </div>
                <div style="margin-top:auto;display:flex;gap:0.75rem;">
                    <button wire:click="openApplyModal({{ $job->id }})"
                        style="flex:1;padding:0.65rem;border-radius:0.75rem;border:none;
                        background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;font-weight:600;">
                        Apply
                    </button>
                </div>
            </article>
        @empty
            <p>No jobs match your filters yet.</p>
        @endforelse
    </div>

    <div>
        {{ $jobs->links() }}
    </div>

    @if ($showApplyModal && $selectedJobId)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:50;">
            <div class="glass" style="width:100%;max-width:520px;padding:1.5rem;">
                <h2>Submit application</h2>
                <p class="muted">Confirm your resume and include a quick note.</p>

                <form wire:submit.prevent="apply" style="display:grid;gap:1rem;margin-top:1rem;">
                    <div>
                        <label style="font-size:0.85rem;color:#a5b4fc;">Cover message</label>
                        <textarea wire:model.defer="coverLetter" rows="4"
                            style="width:100%;margin-top:0.35rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
                        @error('coverLetter')
                            <p class="muted" style="color:#fda4af;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                        <button type="button" wire:click="$set('showApplyModal', false)"
                            style="padding:0.65rem 1.2rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.4);background:transparent;color:#fff;">
                            Cancel
                        </button>
                        <button type="submit"
                            style="padding:0.65rem 1.2rem;border:none;border-radius:0.75rem;background:linear-gradient(90deg,#ff8f24,#8257e5);color:#fff;font-weight:600;">
                            Send application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
