@extends('layouts.jobbridge')

@section('title', $title ?? 'Employee Workspace')

@php
    $employeeMenu = [
        ['label' => 'Dashboard overview', 'route' => 'dashboard', 'aliases' => ['employee.dashboard']],
        ['label' => 'Browse jobs', 'route' => 'employee.jobs'],
        ['label' => 'My applications', 'route' => 'employee.applications'],
        ['label' => 'Saved jobs', 'route' => 'employee.saved-jobs'],
        ['label' => 'Messages / Inbox', 'route' => 'employee.messages'],
        ['label' => 'Contracts & engagements', 'route' => 'employee.contracts'],
        ['label' => 'Profile & resume', 'route' => 'employee.profile'],
        ['label' => 'Account settings', 'route' => 'employee.settings'],
    ];

    $isActive = function ($item) {
        $routes = collect([$item['route'], ...($item['aliases'] ?? [])]);

        return $routes->contains(fn ($name) => request()->routeIs($name));
    };
@endphp

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;align-items:flex-start;">
        <aside class="glass" style="height:fit-content;">
            <h3>Employee Menu</h3>
            <ul style="list-style:none;padding-left:0;display:flex;flex-direction:column;gap:0.5rem;">
                @foreach ($employeeMenu as $item)
                    @php($active = $isActive($item))
                    <li>
                        <a wire:navigate href="{{ route($item['route']) }}"
                            style="display:block;padding:0.6rem 0.85rem;border-radius:0.65rem;font-weight:500;
                            color:{{ $active ? '#fff' : '#cbd5f5' }};
                            background:{{ $active ? 'linear-gradient(90deg, #8257e5, #3a86ff)' : 'transparent' }};
                            border:1px solid {{ $active ? 'rgba(255,255,255,0.25)' : 'rgba(148,163,184,0.2)' }};">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>
        <section class="glass" style="min-height:60vh;padding:1.5rem;display:flex;flex-direction:column;gap:1.5rem;">
            {{ $slot }}
        </section>
    </div>
@endsection
