@extends('layouts.jobbridge')

@section('title', 'Conversation')

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        @if (session('success'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('error') }}</p>
            </div>
        @endif

        <article class="glass" style="margin-bottom:1rem;">
            <h2 style="margin:0;">{{ $application->job->title ?? 'Job' }}</h2>
            <p class="muted" style="margin:0.25rem 0;">Applicant: {{ $application->applicant->user->name ?? 'Applicant' }}</p>
        </article>

        <article class="glass" style="display:grid;gap:0.75rem;">
            @forelse ($messages as $message)
                <div>
                    <p style="margin:0;font-weight:600;">
                        {{ $message->sender->id === auth()->id() ? 'You' : ($message->sender->name ?? 'Employee') }}
                        <span class="muted" style="font-weight:400;">• {{ $message->created_at->diffForHumans() }}</span>
                    </p>
                    <p style="margin:0.25rem 0 0;">{{ $message->body }}</p>
                </div>
            @empty
                <p class="muted" style="margin:0;">No messages yet.</p>
            @endforelse
        </article>

        <article class="glass" style="margin-top:1rem;">
            <form method="POST" action="{{ route('employer.messages.store', $application) }}" style="display:grid;gap:0.75rem;">
                @csrf
                <div>
                    <label for="body" style="display:block;margin-bottom:0.35rem;">Message</label>
                    <textarea id="body" name="body" rows="4" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;"></textarea>
                </div>
                <button type="submit" class="primary-btn" style="width:fit-content;">Send message</button>
            </form>
        </article>
    </section>
@endsection
