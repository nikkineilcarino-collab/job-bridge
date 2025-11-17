<div>
    <div class="section" style="margin:0;padding:0;">
        <h1>Saved jobs</h1>
        <p class="muted">Roles you've bookmarked while browsing.</p>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
        @forelse ($savedJobs as $job)
            <article class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:0.75rem;">
                <div>
                    <h3 style="margin:0;">{{ $job->title }}</h3>
                    <p class="muted" style="margin:0.35rem 0;">{{ $job->employer?->company_name }} • {{ $job->location }}</p>
                </div>
                <p class="muted">{{ \Illuminate\Support\Str::limit($job->description, 110) }}</p>
                <div style="display:flex;gap:0.75rem;margin-top:auto;">
                    <button wire:click="openApplyModal({{ $job->id }})"
                        style="flex:1;padding:0.6rem;border:none;border-radius:0.75rem;background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">
                        Apply
                    </button>
                    <button wire:click="remove({{ $job->id }})"
                        style="flex:1;padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(248,113,113,0.4);background:transparent;color:#fecaca;">
                        Remove
                    </button>
                </div>
            </article>
        @empty
            <p class="muted">You haven't saved any jobs yet.</p>
        @endforelse
    </div>

    @if ($showApplyModal && $selectedJobId)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:50;">
            <div class="glass" style="width:100%;max-width:520px;padding:1.5rem;">
                <h2>Confirm application</h2>
                <form wire:submit.prevent="apply" style="display:grid;gap:1rem;margin-top:1rem;">
                    <div>
                        <label style="font-size:0.85rem;color:#a5b4fc;">Cover message</label>
                        <textarea wire:model.defer="coverLetter" rows="4"
                            style="width:100%;margin-top:0.35rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
                        @error('coverLetter')
                            <p class="muted" style="color:#fca5a5;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                        <button type="button" wire:click="$set('showApplyModal', false)"
                            style="padding:0.65rem 1.2rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.4);background:transparent;color:#fff;">
                            Cancel
                        </button>
                        <button type="submit"
                            style="padding:0.65rem 1.2rem;border:none;border-radius:0.75rem;background:linear-gradient(90deg,#ff8f24,#8257e5);color:#fff;font-weight:600;">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
