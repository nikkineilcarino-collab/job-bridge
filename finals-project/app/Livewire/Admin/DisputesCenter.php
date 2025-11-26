<?php

namespace App\Livewire\Admin;

use App\Models\Dispute;
use App\Models\SupportMessage;
use Livewire\Component;
use Livewire\WithPagination;

class DisputesCenter extends Component
{
    use WithPagination;

    public string $statusFilter = '';
    public string $supportStatusFilter = '';
    public array $notes = [];

    public function setStatusFilter(?string $status): void
    {
        $this->statusFilter = $status ?? '';
        $this->resetPage();
    }

    public function setSupportStatusFilter(?string $status): void
    {
        $this->supportStatusFilter = $status ?? '';
        $this->resetPage('supportPage');
    }

    public function updateStatus(int $disputeId, string $status): void
    {
        Dispute::where('id', $disputeId)->update(['status' => $status]);
    }

    public function updateSupportStatus(int $messageId, string $status): void
    {
        SupportMessage::where('id', $messageId)->update(['status' => $status]);
    }

    public function saveNotes(int $disputeId): void
    {
        $note = $this->notes[$disputeId] ?? '';
        Dispute::where('id', $disputeId)->update(['resolution_notes' => $note]);
        session()->flash('status', 'Notes saved.');
    }

    public function render()
    {
        $disputes = Dispute::with('reporter')
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        $supportMessages = SupportMessage::with('user')
            ->when($this->supportStatusFilter, fn ($q) => $q->where('status', $this->supportStatusFilter))
            ->latest()
            ->paginate(10, ['*'], 'supportPage');

        return view('livewire.admin.disputes-center', [
            'disputes' => $disputes,
            'supportMessages' => $supportMessages,
        ])->layout('layouts.admin', ['title' => 'Disputes & Reports']);
    }
}
