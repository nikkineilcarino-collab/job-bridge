<form wire:submit.prevent="submit" class="glass" style="padding:1.25rem;display:grid;gap:1rem;">
    <div>
        <h1>Post a job</h1>
        <p class="muted">Share opportunities with the JobBridge talent community.</p>
    </div>

    <div>
        <label>Title</label>
        <input type="text" wire:model.defer="title"
            style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        @error('title')
            <p class="muted" style="color:#f87171;">{{ $message }}</p>
        @enderror
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
        <div>
            <label>Location</label>
            <input type="text" wire:model.defer="location"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        </div>
        <div>
            <label>Employment type</label>
            <select wire:model.defer="employmentType"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                <option value="full_time">Full time</option>
                <option value="part_time">Part time</option>
                <option value="contract">Contract</option>
            </select>
        </div>
        <div>
            <label>Work setup</label>
            <select wire:model.defer="workSetup"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                <option value="onsite">On-site</option>
                <option value="hybrid">Hybrid</option>
                <option value="remote">Remote</option>
            </select>
        </div>
        <div>
            <label>Salary range</label>
            <input type="text" wire:model.defer="salaryRange" placeholder="₱60k - ₱90k"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        </div>
    </div>

    <div>
        <label>Description</label>
        <textarea wire:model.defer="description" rows="4"
            style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
    </div>

    <div>
        <label>Requirements</label>
        <textarea wire:model.defer="requirements" rows="3"
            style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
    </div>

    <button type="submit"
        style="padding:0.75rem 1.5rem;border:none;border-radius:0.85rem;background:linear-gradient(90deg,#ff8f24,#8257e5);color:#fff;font-weight:600;">
        Publish job
    </button>
</form>
