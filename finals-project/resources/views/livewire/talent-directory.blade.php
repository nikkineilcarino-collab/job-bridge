@php
    use Illuminate\Support\Str;
@endphp

<div class="section" style="display:flex;flex-direction:column;gap:1.5rem;">
    <form wire:submit.prevent="performSearch" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;">
        <div>
            <h1 style="margin:0;">Talent directory</h1>
            <p class="muted" style="margin:0;">Discover ready-to-hire Filipino professionals.</p>
        </div>
        <div style="display:flex;gap:0.5rem;flex:1;min-width:320px;max-width:620px;">
            <input type="text" wire:model.debounce.400ms="search"
                placeholder="Search by name, headline, location, or skill"
                style="flex:1;padding:0.65rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:rgba(5,8,20,0.35);color:#fff;">
            <button type="submit" class="chip" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;border:none;cursor:pointer;">
                Search
            </button>
            <button type="button" wire:click="$set('search','')" class="chip" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.2);">
                Reset
            </button>
        </div>
    </form>

    @if ($statusMessage)
        <div class="chip" style="align-self:flex-start;background:rgba(16,185,129,0.25);color:#fff;">
            {{ $statusMessage }}
            @if (auth()->check() && auth()->user()->isEmployer())
                <a href="{{ route('employer.messages.inbox') }}" style="color:#fff;text-decoration:underline;margin-left:0.35rem;">Open Messages</a>
            @endif
        </div>
    @endif

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
        @forelse ($talents as $talent)
            <article class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:0.75rem;min-height:260px;justify-content:space-between;">
                <div style="display:grid;gap:0.35rem;">
                    <h3 style="margin:0;">{{ $talent->user?->name }}</h3>
                    <p class="muted" style="margin:0;">{{ $talent->headline ?: 'No headline yet' }}</p>
                    <p class="muted" style="margin:0;">{{ $talent->location ?: 'Philippines' }}</p>
                    <p style="margin:0;">{{ Str::limit($talent->user?->bio ?? 'This talent has not added a summary yet.', 140) }}</p>
                </div>
                <div style="display:grid;gap:0.5rem;margin-top:auto;">
                    @if ($talent->skills && $talent->skills->isNotEmpty())
                        <div style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                            @foreach ($talent->skills->take(4) as $skill)
                                <span class="chip">{{ $skill->name }}</span>
                            @endforeach
                            @if ($talent->skills->count() > 4)
                                <span class="chip">+{{ $talent->skills->count() - 4 }} more</span>
                            @endif
                        </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:0.75rem;flex-wrap:wrap;">
                        <span class="muted" style="font-size:0.85rem;">Updated {{ optional($talent->updated_at)->diffForHumans() }}</span>
                        <div style="display:flex;gap:0.4rem;flex-wrap:wrap;align-items:center;">
                            @if (auth()->check() && auth()->user()->hasRole('admin'))
                                <a class="chip" href="{{ route('admin.talents.show', $talent->id) }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">View</a>
                                <form method="POST" action="{{ route('admin.talents.destroy', $talent->id) }}" style="margin:0;" onsubmit="return confirm('Remove this talent profile?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="chip" style="background:rgba(248,113,113,0.15);color:#fecdd3;border:none;cursor:pointer;">
                                        Remove post
                                    </button>
                                </form>
                            @else
                                @if ($talent->resume_path)
                                    <a href="{{ asset('storage/'.$talent->resume_path) }}" target="_blank" class="chip"
                                        style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">
                                        View resume
                                    </a>
                                @endif
                                <button type="button" wire:click="messageApplicant({{ $talent->id }})"
                                    wire:loading.attr="disabled"
                                    class="chip"
                                    style="border:none;background:linear-gradient(90deg,#10b981,#3b82f6);color:#fff;cursor:pointer;">
                                    Message
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="glass" style="padding:1.5rem;">
                <p class="muted" style="margin:0;">No talents found yet. Encourage employees to complete their profiles.</p>
            </div>
        @endforelse
    </div>

    @if (method_exists($talents, 'hasPages') && $talents->hasPages())
        <div class="section" style="margin-top:0;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
            <div class="muted">
                Showing {{ $talents->firstItem() }} to {{ $talents->lastItem() }} of {{ $talents->total() }} results
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                @if ($talents->onFirstPage())
                    <span class="chip" style="opacity:0.5;cursor:not-allowed;">Previous</span>
                @else
                    <a class="chip" href="{{ $talents->previousPageUrl() }}">Previous</a>
                @endif

                @if ($talents->hasMorePages())
                    <a class="chip" href="{{ $talents->nextPageUrl() }}">Next</a>
                @else
                    <span class="chip" style="opacity:0.5;cursor:not-allowed;">Next</span>
                @endif
            </div>
        </div>
    @endif
</div>
