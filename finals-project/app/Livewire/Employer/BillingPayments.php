<?php

namespace App\Livewire\Employer;

use Livewire\Component;

class BillingPayments extends Component
{
    public array $invoices = [];

    public function mount(): void
    {
        $this->invoices = [
            ['number' => '#2451', 'amount' => '₱12,500', 'status' => 'Paid', 'date' => 'Nov 02, 2025'],
            ['number' => '#2440', 'amount' => '₱11,800', 'status' => 'Paid', 'date' => 'Oct 02, 2025'],
            ['number' => '#2439', 'amount' => '₱11,800', 'status' => 'Overdue', 'date' => 'Sep 02, 2025'],
        ];
    }

    public function render()
    {
        return view('livewire.employer.billing-payments')
            ->layout('layouts.employer', ['title' => 'Billing & payments']);
    }
}
