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
        <span class="bridge-select-wrapper">
            <select wire:model.live="type" class="bridge-select livejobs-filter">
                <option value="">Any type</option>
                <option value="full_time">Full time</option>
                <option value="part_time">Part time</option>
                <option value="contract">Contract</option>
            </select>
        </span>
        <span class="bridge-select-wrapper">
            <select wire:model.live="mode" class="bridge-select livejobs-filter">
                <option value="">Any mode</option>
                <option value="onsite">On-site</option>
                <option value="remote">Remote</option>
                <option value="hybrid">Hybrid</option>
            </select>
        </span>
    </div>

    @if ($statusMessage)
        <div class="chip" style="align-self:flex-start;background:rgba(16,185,129,0.25);color:#fff;">
            {{ $statusMessage }}
        </div>
    @endif

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
        @forelse ($jobs as $job)
            <article class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:0.6rem;min-height:260px;justify-content:space-between;">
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
                @guest
                    <a href="{{ route('register') }}"
                        class="chip" style="align-self:flex-start;background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">
                        Apply on JobBridge
                    </a>
                @else
                    @if (auth()->user()->hasRole('admin'))
                        <a class="chip" href="{{ route('admin.jobs.show', $job->id) }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">
                            Admin: review/takedown
                        </a>
                    @elseif (! auth()->user()->isEmployer())
                        <button type="button" wire:click="apply({{ $job->id }})"
                            wire:loading.attr="disabled" wire:target="apply({{ $job->id }})"
                            class="chip" style="align-self:flex-start;border:none;background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;cursor:pointer;">
                            Apply on JobBridge
                        </button>
                    @endif
                @endguest
            </article>
        @empty
            <p class="muted">No live jobs match your filters yet.</p>
        @endforelse
    </div>

    @if (method_exists($jobs, 'hasPages') && $jobs->hasPages())
        <div class="section" style="margin-top:0;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
            <div class="muted">
                Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} results
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                @if ($jobs->onFirstPage())
                    <span class="chip" style="opacity:0.5;cursor:not-allowed;">Previous</span>
                @else
                    <a class="chip" href="{{ $jobs->previousPageUrl() }}">Previous</a>
                @endif

                @if ($jobs->hasMorePages())
                    <a class="chip" href="{{ $jobs->nextPageUrl() }}">Next</a>
                @else
                    <span class="chip" style="opacity:0.5;cursor:not-allowed;">Next</span>
                @endif
            </div>
        </div>
    @endif
</div>

@once
    @push('styles')
        <style>
            .livejobs-filter {
                min-width: 150px;
            }
        </style>
    @endpush
@endonce
