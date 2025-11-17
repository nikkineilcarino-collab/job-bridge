<div>
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
        <div>
            <h1>Operations overview</h1>
            <p class="muted">Platform health snapshot across users, jobs, and disputes.</p>
        </div>
        <button wire:click="refreshStats" class="chip" style="border:none;cursor:pointer;">Refresh</button>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
        @foreach ($stats as $label => $value)
            <article class="glass" style="padding:1.25rem;">
                <p class="muted" style="margin:0;text-transform:uppercase;font-size:0.75rem;">{{ $label }}</p>
                <p style="font-size:2rem;margin:0.25rem 0 0;font-weight:600;">{{ number_format($value) }}</p>
            </article>
        @endforeach
    </div>
</div>
