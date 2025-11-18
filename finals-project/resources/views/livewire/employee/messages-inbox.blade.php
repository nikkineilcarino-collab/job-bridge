<div style="display:grid;grid-template-columns:280px 1fr;gap:1.5rem;min-height:50vh;">
    <div class="glass" style="padding:1rem;display:flex;flex-direction:column;gap:0.75rem;">
        <h2 style="margin:0;">Conversations</h2>
        @forelse ($conversationList as $conversation)
            <button wire:click="selectConversation({{ $conversation['id'] }})"
                style="text-align:left;padding:0.75rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.3);background:{{ $activeConversationId === $conversation['id'] ? 'rgba(130,87,229,0.2)' : 'transparent' }};color:#fff;cursor:pointer;">
                <strong>{{ $conversation['company'] }}</strong>
                <p class="muted" style="margin:0.15rem 0 0;">{{ $conversation['role'] }}</p>
                <small class="muted">{{ $conversation['snippet'] }}</small>
            </button>
        @empty
            <p class="muted">No conversations yet.</p>
        @endforelse
    </div>

    <div class="glass" style="padding:1rem;display:flex;flex-direction:column;">
        @if ($activeConversationId)
            <div style="border-bottom:1px solid rgba(148,163,184,0.2);padding-bottom:0.75rem;margin-bottom:0.75rem;">
                <h2 style="margin:0;">{{ $activeConversationCompany }}</h2>
                <p class="muted" style="margin:0;">{{ $activeConversationRole ?? 'Conversation thread' }}</p>
            </div>

            <div style="flex:1;overflow-y:auto;display:flex;flex-direction:column;gap:0.75rem;">
                @foreach ($messages as $message)
                    <div style="align-self:{{ $message['mine'] ? 'flex-end' : 'flex-start' }};max-width:75%;">
                        <p class="muted" style="margin:0;font-size:0.75rem;">{{ $message['from'] }} &ndash; {{ $message['time'] }}</p>
                        <div
                            style="padding:0.65rem;border-radius:0.85rem;background:{{ $message['mine'] ? 'linear-gradient(90deg,#3a86ff,#8257e5)' : 'rgba(148,163,184,0.15)' }};">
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
