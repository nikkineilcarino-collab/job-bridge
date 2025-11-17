<?php

namespace App\Livewire\Admin;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Livewire\Component;

class AnalyticsOverview extends Component
{
    public string $range = 'month';
    public array $chartPayload = [];

    public function mount(): void
    {
        $this->generateCharts();
    }

    public function updatedRange(): void
    {
        $this->generateCharts();
    }

    protected function dateRange(): array
    {
        return match ($this->range) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            default => [now()->subDays(30), now()],
        };
    }

    protected function generateCharts(): void
    {
        [$start, $end] = $this->dateRange();

        $userGrowth = User::selectRaw('date(created_at) as day, count(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $jobActivity = Job::selectRaw('date(created_at) as day, count(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $applications = Application::selectRaw('date(created_at) as day, count(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $this->chartPayload = [
            'range' => $this->range,
            'userGrowth' => $this->seriesData($userGrowth, $start, $end),
            'jobActivity' => $this->seriesData($jobActivity, $start, $end),
            'applications' => $this->seriesData($applications, $start, $end),
        ];

        $this->dispatch('analytics-data', data: $this->chartPayload);
    }

    protected function seriesData(Collection $collection, $start, $end): array
    {
        $period = CarbonPeriod::create($start, $end);
        $data = [];

        foreach ($period as $date) {
            $day = $date->format('Y-m-d');
            $data['labels'][] = $date->format('M d');
            $data['values'][] = (int) optional($collection->firstWhere('day', $day))->total;
        }

        return $data;
    }

    public function render()
    {
        return view('livewire.admin.analytics-overview', [
            'payload' => $this->chartPayload,
        ])->layout('layouts.admin', ['title' => 'Analytics Overview']);
    }
}
