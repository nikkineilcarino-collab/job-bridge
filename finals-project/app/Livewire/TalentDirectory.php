<?php

namespace App\Livewire;

use App\Models\Applicant;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class TalentDirectory extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $talents = Applicant::with(['user', 'skills'])
            ->whereHas('user', fn ($q) => $q->where('user_type', 'employee')->whereNull('deleted_at'))
            ->when($this->search, function ($query) {
                $query->where(function ($inner) {
                    $inner->whereHas('user', fn ($sub) => $sub->where('name', 'like', "%{$this->search}%"))
                        ->orWhere('headline', 'like', "%{$this->search}%")
                        ->orWhere('location', 'like', "%{$this->search}%");
                });
            })
            ->orderByDesc('updated_at')
            ->paginate(9);

        return view('livewire.talent-directory', [
            'talents' => $talents,
        ])->layout('layouts.jobbridge', ['title' => 'Talent Directory']);
    }
}
