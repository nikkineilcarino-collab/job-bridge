<div class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
        <h1 style="margin:0;">Applicants per job</h1>
        @if ($jobs->isNotEmpty())
            <select wire:model="jobId"
                style="padding:0.5rem 0.85rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.45);background:rgba(15,23,42,0.85);color:#fff;appearance:none;">
                @foreach ($jobs as $job)
                    <option value="{{ $job->id }}" style="background:#0f172a;color:#fff;">
                        {{ $job->title }} ({{ $job->applications_count }})
                    </option>
                @endforeach
            </select>
        @endif
    </div>

    @if ($jobs->isEmpty())
        <div class="glass" style="padding:1rem;border-radius:0.85rem;">
            <p class="muted" style="margin:0;">No job postings yet. <a wire:navigate href="{{ route('employer.manage-jobs') }}">Create a job</a> to start receiving applicants.</p>
        </div>
    @else
        <div class="grid" style="gap:1rem;">
            @forelse ($applicants as $application)
                <article class="glass" style="padding:1rem;border-radius:0.85rem;display:flex;flex-direction:column;gap:0.35rem;">
                    <h3 style="margin:0;">{{ $application->applicant?->user?->name }}</h3>
                    <p class="muted" style="margin:0;">Applied {{ optional($application->created_at)->diffForHumans() }}</p>
                    <p class="muted" style="margin:0;">Status: <strong>{{ ucfirst($application->status ?? 'pending') }}</strong></p>
                    <div style="display:flex;gap:0.5rem;margin-top:0.5rem;flex-wrap:wrap;">
                        <button wire:click="shortlist({{ $application->id }})" class="chip">Move to shortlist</button>
                        <button wire:click="markHired({{ $application->id }})" class="chip" style="background:rgba(16,185,129,0.2);">Mark hired</button>
                        <button wire:click="markRejected({{ $application->id }})" class="chip" style="background:rgba(248,113,113,0.2);">Mark failed</button>
                    </div>
                </article>
            @empty
                <p class="muted">No applicants yet for this job.</p>
            @endforelse
        </div>
    @endif
</div>
