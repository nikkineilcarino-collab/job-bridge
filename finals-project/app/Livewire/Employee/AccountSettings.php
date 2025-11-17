<?php

namespace App\Livewire\Employee;

use Livewire\Component;

class AccountSettings extends Component
{
    public bool $notifyEmail = true;
    public bool $notifySms = false;

    public function mount(): void
    {
        $preferences = auth()->user()->preferences['notification_channels'] ?? [];
        $this->notifyEmail = in_array('email', $preferences, true);
        $this->notifySms = in_array('sms', $preferences, true);
    }

    public function save(): void
    {
        $channels = collect([
            $this->notifyEmail ? 'email' : null,
            $this->notifySms ? 'sms' : null,
        ])->filter()->values()->all();

        $user = auth()->user();
        $preferences = $user->preferences ?? [];
        $preferences['notification_channels'] = $channels;
        $user->preferences = $preferences;
        $user->save();

        session()->flash('status', 'Settings updated!');
    }

    public function render()
    {
        return view('livewire.employee.account-settings')
            ->layout('layouts.employee', ['title' => 'Account settings']);
    }
}
