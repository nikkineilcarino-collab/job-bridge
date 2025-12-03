<?php

namespace App\Livewire\Employer;

use App\Models\Conversation;
use Livewire\Attributes\On;
use Livewire\Component;

class MessagesInbox extends Component
{
    public array $conversationList = [];
    public array $messages = [];
    public ?int $activeConversationId = null;
    public string $activeConversationName = '';
    public ?string $activeConversationJob = null;
    public string $messageBody = '';
    public ?int $conversation = null;

    protected $queryString = [
        'conversation' => ['except' => null],
    ];

    public function mount(?int $conversation = null): void
    {
        $this->conversation = $conversation;
        $this->refreshConversationList();
    }

    #[On('conversation-updated')]
    public function handleConversationUpdated(): void
    {
        $this->refreshConversationList();
    }

    public function selectConversation(int $conversationId): void
    {
        $this->loadMessages($conversationId);
    }

    public function sendMessage(): void
    {
        $this->validate([
            'messageBody' => ['required', 'string', 'max:1000'],
        ]);

        if (! $this->activeConversationId) {
            return;
        }

        $employerId = auth()->user()->ensureEmployerAccount()->id;

        $conversation = Conversation::where('employer_id', $employerId)
            ->where('id', $this->activeConversationId)
            ->first();

        if (! $conversation) {
            return;
        }

        $message = $conversation->messages()->create([
            'user_id' => auth()->id(),
            'body' => $this->messageBody,
        ]);

        $conversation->update(['last_message_at' => now()]);

        $this->messageBody = '';
        $this->loadMessages($conversation->id);
        $this->refreshConversationList(false);
        $this->dispatch('conversation-updated');
    }

    protected function refreshConversationList(bool $autoLoadMessages = true): void
    {
        $employerId = auth()->user()->ensureEmployerAccount()->id;

        $conversations = Conversation::where('employer_id', $employerId)
            ->with(['applicant.user', 'job'])
            ->with(['messages' => fn ($q) => $q->latest()->limit(1)->with('user')])
            ->orderByDesc('last_message_at')
            ->get();

        $this->conversationList = $conversations->map(function (Conversation $conversation) {
            $lastMessage = $conversation->messages->first();

            return [
                'id' => $conversation->id,
                'name' => $conversation->applicant?->user?->name ?? 'Candidate',
                'job' => $conversation->job?->title ?? 'Role',
                'snippet' => $lastMessage?->body ?? 'Start the conversation',
                'timestamp' => optional($conversation->last_message_at)->diffForHumans() ?? '',
            ];
        })->toArray();

        $ids = $conversations->pluck('id');

        if ($this->activeConversationId && ! $ids->contains($this->activeConversationId)) {
            $this->activeConversationId = null;
            $this->messages = [];
            $this->activeConversationName = '';
            $this->activeConversationJob = null;
        } elseif ($autoLoadMessages) {
            if ($this->conversation && $ids->contains($this->conversation)) {
                $this->loadMessages($this->conversation);
                $this->conversation = null;
            } elseif ($this->activeConversationId) {
                $this->loadMessages($this->activeConversationId);
            } elseif ($conversations->isNotEmpty()) {
                $this->loadMessages($conversations->first()->id);
            }
        }
    }

    protected function loadMessages(int $conversationId): void
    {
        $employerId = auth()->user()->ensureEmployerAccount()->id;

        $conversation = Conversation::where('employer_id', $employerId)
            ->where('id', $conversationId)
            ->with([
                'applicant.user',
                'job',
                'messages' => fn ($q) => $q->orderBy('created_at'),
                'messages.user',
            ])
            ->first();

        if (! $conversation) {
            return;
        }

        $this->activeConversationId = $conversation->id;
        $this->activeConversationName = $conversation->applicant?->user?->name ?? 'Conversation';
        $this->activeConversationJob = $conversation->job?->title;

        $currentUserId = auth()->id();

        $this->messages = $conversation->messages->map(function ($message) use ($currentUserId) {
            $isMine = $message->user_id === $currentUserId;

            return [
                'id' => $message->id,
                'body' => $message->body,
                'from' => $isMine ? 'You' : ($message->user?->name ?? 'Unknown'),
                'mine' => $isMine,
                'time' => optional($message->created_at)->format('H:i'),
            ];
        })->toArray();
    }

    public function render()
    {
        return view('livewire.employer.messages-inbox')
            ->layout('layouts.employer', ['title' => 'Messages']);
    }
}
