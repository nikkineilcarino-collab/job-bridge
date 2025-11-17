<?php

namespace App\Livewire\Employee;

use Livewire\Component;

class ContractsEngagements extends Component
{
    public array $contracts = [];

    public function mount(): void
    {
        $this->contracts = [
            [
                'job' => 'Product Designer',
                'company' => 'Nova Labs',
                'start' => 'Jan 10, 2025',
                'end' => 'Present',
                'rate' => '₱1200/hr',
            ],
            [
                'job' => 'Customer Success Lead',
                'company' => 'Brightpath',
                'start' => 'Jun 2, 2024',
                'end' => 'Oct 12, 2024',
                'rate' => '₱90k/mo',
            ],
        ];
    }

    public function render()
    {
        return view('livewire.employee.contracts-engagements')
            ->layout('layouts.employee', ['title' => 'Contracts & engagements']);
    }
}
