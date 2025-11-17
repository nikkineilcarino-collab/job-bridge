<div>
    <div class="section" style="margin:0;padding:0;">
        <h1>Profile & resume</h1>
        <p class="muted">Keep your story and documents up to date.</p>
    </div>

    <form wire:submit.prevent="save" class="glass" style="padding:1.25rem;display:grid;gap:1rem;">
        <div>
            <label style="font-size:0.85rem;color:#a5b4fc;">Headline</label>
            <input type="text" wire:model.defer="headline"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            @error('headline')
                <p class="muted" style="color:#f87171;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label style="font-size:0.85rem;color:#a5b4fc;">Summary</label>
            <textarea wire:model.defer="summary" rows="4"
                style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;"></textarea>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
            <div>
                <label style="font-size:0.85rem;color:#a5b4fc;">Skills</label>
                <input type="text" wire:model.defer="skills" placeholder="Laravel, React, UX..."
                    style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </div>
            <div>
                <label style="font-size:0.85rem;color:#a5b4fc;">Experience summary</label>
                <input type="text" wire:model.defer="experience" placeholder="5 years product design"
                    style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </div>
            <div>
                <label style="font-size:0.85rem;color:#a5b4fc;">Education</label>
                <input type="text" wire:model.defer="education" placeholder="BS Computer Science"
                    style="width:100%;padding:0.7rem;margin-top:0.35rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </div>
        </div>

        <div>
            <label style="font-size:0.85rem;color:#a5b4fc;">Upload resume</label>
            <input type="file" wire:model="resume" accept=".pdf,.doc,.docx"
                style="display:block;margin-top:0.35rem;color:#fff;">
            @error('resume')
                <p class="muted" style="color:#f87171;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:flex;justify-content:flex-end;">
            <button type="submit"
                style="padding:0.75rem 1.5rem;border:none;border-radius:0.85rem;background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;font-weight:600;">
                Save profile
            </button>
        </div>
    </form>
</div>
