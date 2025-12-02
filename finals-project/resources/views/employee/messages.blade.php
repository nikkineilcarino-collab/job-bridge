@extends('layouts.jobbridge')

@section('title', 'Messages')

@section('content')
    <section class="section">
        <h1>Inbox</h1>
        <p class="muted">Stay in touch with employers.</p>

        <div class="glass">
            @forelse ($messages as $message)
                <div style="padding:1rem 0;border-bottom:1px solid rgba(148,163,184,0.25);">
                    <p style="margin:0;font-weight:600;">{{ $message['from'] ?? 'Employer' }}</p>
                    <p class="muted" style="margin:0.25rem 0 0;">{{ $message['preview'] ?? 'Message preview' }}</p>
                </div>
            @empty
                <p class="muted" style="margin:0;">No messages yet.</p>
            @endforelse
        </div>
    </section>
@endsection
