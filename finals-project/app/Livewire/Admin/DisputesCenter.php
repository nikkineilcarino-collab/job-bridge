<?php

namespace App\Livewire\Admin;

use App\Models\Dispute;
use Livewire\Component;
use Livewire\WithPagination;

class DisputesCenter extends Component
{
    use WithPagination;

    public string $statusFilter = '';
    public array $notes = [];

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updateStatus(int $disputeId, string $status): void
    {
        Dispute::where('id', $disputeId)->update(['status' => $status]);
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

        return view('livewire.admin.disputes-center', [
            'disputes' => $disputes,
        ])->layout('layouts.admin', ['title' => 'Disputes & Reports']);
    }
}
