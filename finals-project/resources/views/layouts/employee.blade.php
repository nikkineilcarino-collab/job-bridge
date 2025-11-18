@extends('layouts.jobbridge')

@section('title', $title ?? 'Employee Workspace')

@php
    $employeeMenu = [
        ['label' => 'Dashboard overview', 'routes' => ['dashboard', 'employee.dashboard']],
        ['label' => 'Browse jobs', 'routes' => ['employee.jobs']],
        ['label' => 'My applications', 'routes' => ['employee.applications']],
        ['label' => 'Saved jobs', 'routes' => ['employee.saved-jobs']],
        ['label' => 'Messages / Inbox', 'routes' => ['employee.messages']],
        ['label' => 'Contracts & engagements', 'routes' => ['employee.contracts']],
        ['label' => 'Profile & resume', 'routes' => ['employee.profile']],
        ['label' => 'Account settings', 'routes' => ['employee.settings']],
    ];
@endphp

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;align-items:flex-start;">
        <aside class="glass" style="height:fit-content;">
            <h3>Employee Menu</h3>
            <ul style="list-style:none;padding-left:0;display:flex;flex-direction:column;gap:0.5rem;">
                @foreach ($employeeMenu as $item)
                    @php($routes = $item['routes'])
                    @php($active = request()->routeIs(...$routes))
                    <li>
                        <a wire:navigate href="{{ route($routes[0]) }}"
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
