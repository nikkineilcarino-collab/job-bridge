<?php

namespace App\Livewire\Employee;

use App\Models\Contract;
use Livewire\Attributes\On;
use Livewire\Component;

class ContractsEngagements extends Component
{
    public ?Contract $selectedContract = null;
    public bool $showModal = false;

    #[On('contract-updated')]
    public function render()
    {
        $applicant = auth()->user()->ensureApplicantProfile();

        $contracts = $applicant->contracts()
            ->with(['job.employer.user'])
            ->latest('start_date')
            ->get();

        return view('livewire.employee.contracts-engagements', [
            'contracts' => $contracts,
        ])->layout('layouts.employee', ['title' => 'Contracts & engagements']);
    }

    public function viewContract(int $contractId): void
    {
        $applicantId = auth()->user()->ensureApplicantProfile()->id;

        $this->selectedContract = Contract::where('applicant_id', $applicantId)
            ->with(['job.employer.user'])
            ->find($contractId);

        $this->showModal = (bool) $this->selectedContract;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->selectedContract = null;
    }
}
