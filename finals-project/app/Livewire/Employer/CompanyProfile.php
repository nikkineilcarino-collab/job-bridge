<?php

namespace App\Livewire\Employer;

use Livewire\Component;

class CompanyProfile extends Component
{
    public string $company_name = '';
    public string $industry = '';
    public string $team_size = '';
    public string $website = '';
    public string $about = '';

    public function mount(): void
    {
        $user = auth()->user();
        $employer = $user->ensureEmployerAccount();
        $companyPrefs = $user->preferences['company'] ?? [];

        $this->company_name = $employer->company_name ?? $user->name . ' Co.';
        $this->industry = $employer->industry ?? '';
        $this->team_size = $companyPrefs['team_size'] ?? '';
        $this->website = $employer->website ?? '';
        $this->about = $employer->description ?? '';
    }

    public function save(): void
    {
        $data = $this->validate([
            'company_name' => ['required', 'string', 'max:180'],
            'industry' => ['nullable', 'string', 'max:120'],
            'team_size' => ['nullable', 'string', 'max:60'],
            'website' => ['nullable', 'string', 'max:180'],
            'about' => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        $employer = $user->ensureEmployerAccount();
        $employer->fill([
            'company_name' => $data['company_name'],
            'industry' => $data['industry'],
            'website' => $data['website'],
            'description' => $data['about'],
        ]);
        $employer->save();

        $preferences = $user->preferences ?? [];
        $preferences['company'] = array_merge($preferences['company'] ?? [], [
            'team_size' => $data['team_size'],
        ]);
        $user->preferences = $preferences;
        $user->save();

        session()->flash('status', 'Company profile updated!');
    }

    public function render()
    {
        return view('livewire.employer.company-profile')
            ->layout('layouts.employer', ['title' => 'Company profile & settings']);
    }
}
