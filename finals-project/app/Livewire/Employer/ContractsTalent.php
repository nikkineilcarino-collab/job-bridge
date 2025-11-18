<?php

namespace App\Livewire\Employer;

use App\Models\Contract;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\On;
use Livewire\Component;

class ContractsTalent extends Component
{
    use AuthorizesRequests;

    public ?Contract $currentContract = null;
    public bool $showFormModal = false;
    public bool $showExtendModal = false;
    public string $extendEndDate = '';

    public array $form = [
        'role_title' => '',
        'company_name' => '',
        'start_date' => '',
        'end_date' => '',
        'rate' => '',
        'rate_type' => '',
        'status' => 'active',
        'notes' => '',
    ];

    #[On('contract-updated')]
    public function render()
    {
        $contracts = auth()->user()
            ->ensureEmployerAccount()
            ->contracts()
            ->with(['applicant.user', 'job'])
            ->latest('start_date')
            ->get();

        return view('livewire.employer.contracts-talent', [
            'contracts' => $contracts,
        ])->layout('layouts.employer', ['title' => 'Contracts & talent']);
    }

    public function viewContract(int $contractId): void
    {
        $contract = $this->loadContractForEmployer($contractId);
        if (! $contract) {
            return;
        }

        $this->currentContract = $contract;
        $this->form = [
            'role_title' => $contract->role_title,
            'company_name' => $contract->company_name,
            'start_date' => optional($contract->start_date)->format('Y-m-d'),
            'end_date' => optional($contract->end_date)->format('Y-m-d'),
            'rate' => $contract->rate,
            'rate_type' => $contract->rate_type,
            'status' => $contract->status,
            'notes' => $contract->notes,
        ];

        $this->showFormModal = true;
    }

    public function saveContract(): void
    {
        if (! $this->currentContract) {
            return;
        }

        $validated = $this->validate([
            'form.role_title' => ['nullable', 'string', 'max:255'],
            'form.company_name' => ['nullable', 'string', 'max:255'],
            'form.start_date' => ['nullable', 'date'],
            'form.end_date' => ['nullable', 'date', 'after_or_equal:form.start_date'],
            'form.rate' => ['nullable', 'string', 'max:255'],
            'form.rate_type' => ['nullable', 'string', 'max:255'],
            'form.status' => ['required', 'string', 'max:50'],
            'form.notes' => ['nullable', 'string'],
        ])['form'];

        $this->currentContract->update($validated);

        $this->showFormModal = false;
        $this->dispatch('contract-updated');
    }

    public function openExtend(int $contractId): void
    {
        $contract = $this->loadContractForEmployer($contractId);
        if (! $contract) {
            return;
        }

        $this->currentContract = $contract;
        $this->extendEndDate = optional($contract->end_date)->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->showExtendModal = true;
    }

    public function extendContract(): void
    {
        if (! $this->currentContract) {
            return;
        }

        $validated = $this->validate([
            'extendEndDate' => ['required', 'date'],
        ]);

        $this->currentContract->update([
            'end_date' => $validated['extendEndDate'],
            'status' => 'active',
        ]);

        $this->showExtendModal = false;
        $this->dispatch('contract-updated');
    }

    public function endContract(int $contractId): void
    {
        $contract = $this->loadContractForEmployer($contractId);
        if (! $contract) {
            return;
        }

        $contract->update([
            'status' => 'ended',
            'end_date' => now()->toDateString(),
        ]);

        $this->dispatch('contract-updated');
    }

    private function loadContractForEmployer(int $contractId): ?Contract
    {
        $employerId = auth()->user()->ensureEmployerAccount()->id;

        return Contract::where('employer_id', $employerId)->find($contractId);
    }
}
