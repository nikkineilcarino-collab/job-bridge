<form wire:submit.prevent="save" class="glass" style="padding:1.25rem;display:grid;gap:1rem;">
    <div>
        <h1>Company profile</h1>
        <p class="muted">Tell talent what makes your company special.</p>
    </div>

    <div>
        <label>Company name</label>
        <input type="text" wire:model.defer="company_name"
            style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        @error('company_name')
            <p class="muted" style="color:#f87171;">{{ $message }}</p>
        @enderror
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
        <div>
            <label>Industry</label>
            <input type="text" wire:model.defer="industry"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        </div>
        <div>
            <label>Team size</label>
            <input type="text" wire:model.defer="team_size" placeholder="10-50"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        </div>
        <div>
            <label>Website</label>
            <input type="text" wire:model.defer="website" placeholder="https://"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        </div>
    </div>

    <div>
        <label>About</label>
        <textarea wire:model.defer="about" rows="4"
            style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
    </div>

    <button type="submit"
        style="padding:0.75rem 1.5rem;border:none;border-radius:0.85rem;background:linear-gradient(90deg,#ff8f24,#8257e5);color:#fff;font-weight:600;">
        Save profile
    </button>
</form>
