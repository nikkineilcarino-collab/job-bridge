@extends('layouts.jobbridge')

@section('title', 'Messages')

@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp
    <section class="section">
        <h1>Messages / Inbox</h1>
        <p class="muted">Conversations for your applications.</p>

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

        @if ($applications->isEmpty())
            <div class="glass">
                <p class="muted" style="margin:0;">No conversations yet.</p>
            </div>
        @else
            <div class="glass" style="padding:1rem;border-radius:18px;">
                <div style="display:flex;flex-direction:column;gap:0.75rem;">
                    <div>
                        <label for="conversationSearch" class="muted" style="font-weight:600;display:block;margin-bottom:0.35rem;">Search conversations</label>
                        <input id="conversationSearch" type="text" placeholder="Search by company or snippet"
                               style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.65rem;font:inherit;">
                    </div>
                    <div id="conversationList" style="display:flex;flex-direction:column;gap:0.5rem;">
                        @foreach ($applications as $application)
                            @php
                                $lastMessage = $application->messages()->latest()->first();
                            @endphp
                            <a href="{{ route('employee.messages.show', $application) }}"
                               class="conversation-item"
                               data-text="{{ strtolower(($application->job->employer->company_name ?? '') . ' ' . ($lastMessage->body ?? '')) }}"
                               style="display:flex;flex-direction:column;gap:0.25rem;padding:0.75rem 0.85rem;border-radius:12px;text-decoration:none;color:#e2e8f0;border:1px solid rgba(148,163,184,0.15);background:rgba(15,23,42,0.55);"
                               onmouseover="this.style.background='rgba(255,255,255,0.04)'"
                               onmouseout="this.style.background='rgba(15,23,42,0.55)'">
                                <span style="font-weight:600;">{{ $application->job->employer->company_name ?? 'Company' }}</span>
                                <span class="muted" style="font-size:0.9rem;">{{ Str::limit($lastMessage->body ?? 'Tap to open conversation', 25, '…') }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        @endif
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('conversationSearch');
            const items = Array.from(document.querySelectorAll('.conversation-item'));

            if (searchInput && items.length) {
                searchInput.addEventListener('input', () => {
                    const term = searchInput.value.toLowerCase().trim();
                    items.forEach(item => {
                        const text = item.getAttribute('data-text') || '';
                        item.style.display = text.includes(term) ? 'flex' : 'none';
                    });
                });
            }
        });
    </script>
@endsection
