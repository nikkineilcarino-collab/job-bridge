@php
    use Illuminate\Support\Str;
@endphp

<div class="section" style="display:flex;flex-direction:column;gap:1.5rem;">
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h1 style="margin:0;">Talent directory</h1>
            <p class="muted" style="margin:0;">Discover ready-to-hire Filipino professionals.</p>
        </div>
        <input type="text" wire:model.debounce.400ms="search" placeholder="Search talent by name, role, or location"
            style="flex:1;min-width:220px;padding:0.65rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
        @forelse ($talents as $talent)
            <article class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:0.5rem;">
                <div>
                    <h3 style="margin:0;">{{ $talent->user?->name }}</h3>
                    <p class="muted" style="margin:0.25rem 0 0;">{{ $talent->headline ?: 'No headline yet' }}</p>
                </div>
                <p class="muted" style="margin:0;">{{ $talent->location ?: 'Philippines' }}</p>
                <p>{{ Str::limit($talent->user?->bio ?? 'This talent has not added a summary yet.', 150) }}</p>
                @if ($talent->skills->isNotEmpty())
                    <div style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                        @foreach ($talent->skills->take(4) as $skill)
                            <span class="chip">{{ $skill->name }}</span>
                        @endforeach
                        @if ($talent->skills->count() > 4)
                            <span class="chip">+{{ $talent->skills->count() - 4 }} more</span>
                        @endif
                    </div>
                @endif
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:0.75rem;gap:0.5rem;">
                    <span class="muted" style="font-size:0.85rem;">Updated {{ optional($talent->updated_at)->diffForHumans() }}</span>
                    @if ($talent->resume_path)
                        <a href="{{ asset('storage/'.$talent->resume_path) }}" target="_blank" class="chip"
                            style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">
                            View resume
                        </a>
                    @else
                        <span class="chip" style="background:rgba(148,163,184,0.2);color:#cbd5f5;">No resume yet</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="glass" style="padding:1.5rem;">
                <p class="muted" style="margin:0;">No talents found yet. Encourage employees to complete their profiles.</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $talents->links() }}
    </div>
</div>
