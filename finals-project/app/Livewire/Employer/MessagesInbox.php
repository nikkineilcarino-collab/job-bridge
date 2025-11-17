<?php

namespace App\Livewire\Employer;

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
                'candidate' => 'Ava Santiago',
                'job' => 'Laravel Developer',
                'messages' => [
                    ['from' => 'Ava', 'body' => 'Thanks for the shortlist! Happy to answer questions.', 'time' => '10:20'],
                    ['from' => 'You', 'body' => 'Great, let’s schedule an interview.', 'time' => '10:23'],
                ],
            ],
            [
                'candidate' => 'Miguel Flores',
                'job' => 'Product Manager',
                'messages' => [
                    ['from' => 'You', 'body' => 'Can you share your latest deck?', 'time' => '14:03'],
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
        return view('livewire.employer.messages-inbox')
            ->layout('layouts.employer', ['title' => 'Messages']);
    }
}
