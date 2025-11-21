<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SupportMessageNotification extends Notification
{
    use Queueable;

    public function __construct(private array $payload)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('[JobBridge Support] ' . ($this->payload['subject'] ?? 'New message'))
            ->greeting('Hello Admin,')
            ->line('A new support submission was received.')
            ->line('Type: ' . ($this->payload['type'] ?? 'message'))
            ->line('From: ' . ($this->payload['name'] ?? ''))
            ->line('Email: ' . ($this->payload['email'] ?? ''))
            ->line('Message:')
            ->line($this->payload['message'] ?? '')
            ->salutation('— JobBridge Support');
    }
}
