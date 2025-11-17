<?php

namespace App\Livewire\Employee;

use Livewire\Component;

class MessagesInbox extends Component
{
    public array $conversations = [];
    public int $activeConversation = 0;
    public string $messageBody = '';

    public function mount(): void
    {
        $this->conversations = [
            [
                'company' => 'Nova Labs',
                'snippet' => 'We loved your profile—let’s chat!',
                'messages' => [
                    ['from' => 'Nova Labs', 'body' => 'Thanks for applying! Could you meet Friday?', 'time' => '09:12'],
                    ['from' => 'You', 'body' => 'Friday works great for me.', 'time' => '09:20'],
                ],
            ],
            [
                'company' => 'Brightpath',
                'snippet' => 'Interview confirmed for next week.',
                'messages' => [
                    ['from' => 'Brightpath', 'body' => 'Confirming interview on Tuesday 2PM.', 'time' => '13:01'],
                ],
            ],
        ];
    }

    public function selectConversation(int $index): void
    {
        $this->activeConversation = $index;
        $this->messageBody = '';
    }

    public function sendMessage(): void
    {
        $this->validate([
            'messageBody' => ['required', 'string', 'max:500'],
        ]);

        $this->conversations[$this->activeConversation]['messages'][] = [
            'from' => 'You',
            'body' => $this->messageBody,
            'time' => now()->format('H:i'),
        ];

        $this->messageBody = '';
    }

    public function render()
    {
        return view('livewire.employee.messages-inbox')
            ->layout('layouts.employee', ['title' => 'Inbox']);
    }
}
