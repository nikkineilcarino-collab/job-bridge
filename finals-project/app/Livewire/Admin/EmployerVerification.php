<?php

namespace App\Livewire\Admin;

use App\Models\Employer;
use Livewire\Component;

class EmployerVerification extends Component
{
    public ?int $activeEmployerId = null;
    public string $notes = '';
    public bool $showModal = false;

    public function getPendingEmployersProperty()
    {
        return Employer::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->get();
    }

    public function viewDocuments(int $employerId): void
    {
        $this->activeEmployerId = $employerId;
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->reset(['showModal', 'notes', 'activeEmployerId']);
    }

    public function approve(int $employerId): void
    {
        $employer = Employer::findOrFail($employerId);
        $employer->update([
            'verified_at' => now(),
            'verification_status' => 'approved',
            'verification_notes' => $this->notes,
        ]);

        $this->closeModal();
        session()->flash('status', 'Employer approved.');
    }

    public function reject(int $employerId): void
    {
        $employer = Employer::findOrFail($employerId);
        $employer->update([
            'verified_at' => null,
            'verification_status' => 'rejected',
            'verification_notes' => $this->notes,
        ]);

        $this->closeModal();
        session()->flash('status', 'Employer rejected.');
    }

    public function render()
    {
        return view('livewire.admin.employer-verification', [
            'pendingEmployers' => $this->pendingEmployers,
        ])->layout('layouts.admin', ['title' => 'Employer Verification']);
    }
}
