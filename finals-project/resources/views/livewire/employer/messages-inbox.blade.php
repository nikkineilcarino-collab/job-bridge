<div style="display:grid;grid-template-columns:280px 1fr;gap:1.5rem;min-height:50vh;">
    <div class="glass" style="padding:1rem;display:flex;flex-direction:column;gap:0.75rem;">
        <h2 style="margin:0;">Conversations</h2>
        @foreach ($conversations as $index => $conversation)
            <button wire:click="selectConversation({{ $index }})"
                style="text-align:left;padding:0.75rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:{{ $activeConversation === $index ? 'rgba(255,143,36,0.2)' : 'transparent' }};color:#fff;cursor:pointer;">
                <strong>{{ $conversation['candidate'] }}</strong>
                <p class="muted" style="margin:0.25rem 0 0;">{{ $conversation['job'] }}</p>
            </button>
        @endforeach
    </div>

    <div class="glass" style="padding:1rem;display:flex;flex-direction:column;">
        @php($active = $conversations[$activeConversation] ?? null)
        @if ($active)
            <div style="border-bottom:1px solid rgba(148,163,184,0.2);padding-bottom:0.75rem;margin-bottom:0.75rem;">
                <h2 style="margin:0;">{{ $active['candidate'] }}</h2>
                <p class="muted" style="margin:0;">{{ $active['job'] }}</p>
            </div>

            <div style="flex:1;overflow-y:auto;display:flex;flex-direction:column;gap:0.75rem;">
                @foreach ($active['messages'] as $message)
                    <div style="align-self:{{ $message['from'] === 'You' ? 'flex-end' : 'flex-start' }};max-width:75%;">
                        <p class="muted" style="margin:0;font-size:0.75rem;">{{ $message['from'] }} • {{ $message['time'] }}</p>
                        <div
                            style="padding:0.65rem;border-radius:0.85rem;background:{{ $message['from'] === 'You' ? 'linear-gradient(90deg,#ff8f24,#3a86ff)' : 'rgba(148,163,184,0.15)' }};">
                            {{ $message['body'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <form wire:submit.prevent="sendMessage" style="margin-top:1rem;display:flex;gap:0.5rem;">
                <input type="text" wire:model.defer="messageBody" placeholder="Type your reply"
                    style="flex:1;padding:0.65rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
                <button type="submit"
                    style="padding:0.65rem 1.2rem;border:none;border-radius:0.85rem;background:linear-gradient(90deg,#ff8f24,#8257e5);color:#fff;">
                    Send
                </button>
            </form>
        @else
            <p class="muted">Select a conversation.</p>
        @endif
    </div>
</div>
