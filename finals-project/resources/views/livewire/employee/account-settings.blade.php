<div class="glass" style="padding:1.25rem;display:grid;gap:1.25rem;">
    <div>
        <h1>Account settings</h1>
        <p class="muted">Control how JobBridge keeps in touch.</p>
    </div>

    <section>
        <h2>Personal info</h2>
        <p style="margin:0.35rem 0;">Name: <strong>{{ auth()->user()->name }}</strong></p>
        <p style="margin:0.35rem 0;">Email: <strong>{{ auth()->user()->email }}</strong></p>
    </section>

    <form wire:submit.prevent="save" style="display:grid;gap:0.75rem;">
        <h2>Notifications</h2>
        <label style="display:flex;align-items:center;gap:0.5rem;">
            <input type="checkbox" wire:model="notifyEmail"> Email updates
        </label>
        <label style="display:flex;align-items:center;gap:0.5rem;">
            <input type="checkbox" wire:model="notifySms"> SMS reminders
        </label>
        <button type="submit"
            style="align-self:flex-start;padding:0.6rem 1.2rem;border:none;border-radius:0.75rem;background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">
            Save preferences
        </button>
    </form>

    <section>
        <h2>Security</h2>
        <a wire:navigate href="{{ route('user-password.edit') }}" class="chip">Update password</a>
        <a wire:navigate href="{{ route('two-factor.show') }}" class="chip">Two-factor settings</a>
    </section>
</div>
