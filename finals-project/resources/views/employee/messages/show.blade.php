@extends('layouts.jobbridge')

@section('title', 'Conversation')

@section('content')
    @php
        $employer = $application->job->employer ?? null;
        $job = $application->job ?? null;
    @endphp
    <section class="section" style="max-width:1000px;margin:0 auto;">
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

        <article class="glass" style="margin-bottom:1rem;padding:1.25rem;border-radius:18px;">
            <div style="border-bottom:1px solid rgba(148,163,184,0.25);padding-bottom:0.75rem;margin-bottom:0.75rem;">
                <h2 style="margin:0;font-weight:700;">{{ $employer->company_name ?? 'Company' }}</h2>
                <p class="muted" style="margin:0.25rem 0 0;">{{ $job->title ?? 'Job' }}</p>
            </div>

            <div id="messagesContainer" style="max-height:60vh;overflow-y:auto;padding-right:0.25rem;display:flex;flex-direction:column;gap:0.75rem;">
                @forelse ($messages as $message)
                    @php $isMine = $message->sender->id === auth()->id(); @endphp
                    <div style="display:flex;justify-content:{{ $isMine ? 'flex-end' : 'flex-start' }};">
                        <div style="max-width:70%;padding:0.75rem;border-radius:14px;background:{{ $isMine ? 'linear-gradient(135deg,#f59e0b,#8b5cf6)' : 'rgba(15,23,42,0.75)' }};color:#e2e8f0;box-shadow:0 10px 25px rgba(0,0,0,0.25);">
                            <p style="margin:0;font-weight:600;">{{ $isMine ? 'You' : ($message->sender->name ?? 'Employer') }}</p>
                            <p style="margin:0.35rem 0 0;">{{ $message->body }}</p>
                            <p class="muted" style="margin:0.35rem 0 0;font-size:0.8rem;color:rgba(226,232,240,0.7);">
                                {{ $message->created_at->format('M d, Y g:i A') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="muted" style="margin:0;text-align:center;">No messages yet.</p>
                @endforelse
            </div>
        </article>

        <article class="glass" style="margin-top:1rem;">
            <form id="messageForm" method="POST" action="{{ route('employee.messages.store', $application) }}" style="display:grid;gap:0.75rem;">
                @csrf
                <div>
                    <label for="body" style="display:block;margin-bottom:0.35rem;">Message</label>
                    <textarea id="body" name="body" rows="3" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;"></textarea>
                </div>
                <button id="sendButton" type="submit" class="primary-btn" style="width:fit-content;">Send message</button>
            </form>
        </article>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const box = document.getElementById('messagesContainer');
            if (box) {
                box.scrollTop = box.scrollHeight;
            }

            const textarea = document.getElementById('body');
            const sendButton = document.getElementById('sendButton');

            if (textarea && sendButton) {
                textarea.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        sendButton.click();
                    }
                });
            }
        });
    </script>
@endsection
