<?php

namespace App\Livewire\Employee;

use App\Models\Conversation;
use Livewire\Attributes\On;
use Livewire\Component;

class MessagesInbox extends Component
{
    public array $conversationList = [];
    public array $messages = [];
    public ?int $activeConversationId = null;
    public string $activeConversationCompany = '';
    public ?string $activeConversationRole = null;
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

        $applicantId = auth()->user()->ensureApplicantProfile()->id;

        $conversation = Conversation::where('applicant_id', $applicantId)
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
        $applicantId = auth()->user()->ensureApplicantProfile()->id;

        $conversations = Conversation::where('applicant_id', $applicantId)
            ->with(['job.employer.user', 'employer.user'])
            ->with(['messages' => fn ($q) => $q->latest()->limit(1)->with('user')])
            ->orderByDesc('last_message_at')
            ->get();

        $this->conversationList = $conversations->map(function (Conversation $conversation) {
            $lastMessage = $conversation->messages->first();

            return [
                'id' => $conversation->id,
                'company' => $conversation->job?->employer?->company_name
                    ?? $conversation->employer?->company_name
                    ?? 'Employer',
                'role' => $conversation->job?->title ?? 'Direct outreach',
                'snippet' => $lastMessage?->body ?? 'Start the conversation',
                'timestamp' => optional($conversation->last_message_at)->diffForHumans() ?? '',
            ];
        })->toArray();

        $ids = $conversations->pluck('id');

        if ($this->activeConversationId && ! $ids->contains($this->activeConversationId)) {
            $this->activeConversationId = null;
            $this->messages = [];
            $this->activeConversationCompany = '';
            $this->activeConversationRole = null;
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
        $applicantId = auth()->user()->ensureApplicantProfile()->id;

        $conversation = Conversation::where('applicant_id', $applicantId)
            ->where('id', $conversationId)
            ->with([
                'job.employer.user',
                'employer.user',
                'messages' => fn ($q) => $q->orderBy('created_at'),
                'messages.user',
            ])
            ->first();

        if (! $conversation) {
            return;
        }

        $this->activeConversationId = $conversation->id;
        $this->activeConversationCompany = $conversation->job?->employer?->company_name
            ?? $conversation->employer?->company_name
            ?? 'Employer';
        $this->activeConversationRole = $conversation->job?->title ?? 'Direct outreach';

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
        return view('livewire.employee.messages-inbox')
            ->layout('layouts.employee', ['title' => 'Messages']);
    }
}
