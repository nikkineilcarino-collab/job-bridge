@extends('layouts.jobbridge')

@section('title', 'Trashed Jobs')

@section('content')
    <section class="section">
        <h1>Trashed jobs</h1>
        <p class="muted">Soft-deleted postings you can review or restore.</p>

        @if (session('status'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('status') }}</p>
            </div>
        @endif

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
            @forelse ($jobs as $job)
                <article class="glass">
                    <h3 style="margin:0;">{{ $job->title }}</h3>
                    <p class="muted" style="margin:0.25rem 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
                    <p class="muted" style="margin:0;">Deleted: {{ optional($job->deleted_at)->diffForHumans() }}</p>
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.75rem;">
                        <a class="chip" href="{{ route('admin.jobs.show', $job->id) }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">View</a>
                        <form method="POST" action="{{ route('admin.jobs.restore', $job->id) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="chip" style="border:none;background:linear-gradient(90deg,#10b981,#3b82f6);color:#fff;cursor:pointer;">Restore</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="glass">
                    <p class="muted" style="margin:0;">No trashed jobs.</p>
                </div>
            @endforelse
        </div>

        @if (method_exists($jobs, 'links'))
            <div style="margin-top:1.5rem;">
                {{ $jobs->links() }}
            </div>
        @endif
    </section>
@endsection
