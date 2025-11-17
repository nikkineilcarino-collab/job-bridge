<?php

namespace App\Livewire\Admin;

use App\Models\Application;
use App\Models\Dispute;
use App\Models\Employer;
use App\Models\Interview;
use App\Models\Job;
use App\Models\User;
use Livewire\Component;

class OperationsDashboard extends Component
{
    public array $stats = [];

    public function mount(): void
    {
        $this->refreshStats();
    }

    public function refreshStats(): void
    {
        $this->stats = [
            'Total users' => User::count(),
            'Total employers' => Employer::count(),
            'Total employees' => User::where('user_type', User::TYPE_EMPLOYEE)->count(),
            'Active job posts' => Job::where('status', 'open')->count(),
            'Applications today' => Application::whereDate('created_at', today())->count(),
            'Interviews today' => Interview::whereDate('scheduled_time', today())->count(),
            'Pending disputes' => Dispute::whereIn('status', ['open', 'investigating'])->count(),
        ];
    }

    public function render()
    {
        return view('livewire.admin.operations-dashboard')
            ->layout('layouts.admin', ['title' => 'Operations Dashboard']);
    }
}
