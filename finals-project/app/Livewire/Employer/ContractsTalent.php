<?php

namespace App\Livewire\Employer;

use Livewire\Component;

class ContractsTalent extends Component
{
    public array $contracts = [];

    public function mount(): void
    {
        $this->contracts = [
            ['name' => 'Ava Santiago', 'job' => 'Product Designer', 'dates' => 'Jan 2024 – Present', 'rate' => '₱1200/hr'],
            ['name' => 'Miguel Flores', 'job' => 'Laravel Developer', 'dates' => 'Jul 2023 – Dec 2023', 'rate' => '₱80k/mo'],
        ];
    }

    public function render()
    {
        return view('livewire.employer.contracts-talent')
            ->layout('layouts.employer', ['title' => 'Contracts & talent']);
    }
}
