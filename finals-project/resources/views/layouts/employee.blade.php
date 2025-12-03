@extends('layouts.jobbridge')

@section('title', $title ?? 'Employee Workspace')

@php
    $employeeMenu = [
        ['label' => 'Dashboard overview', 'routes' => ['dashboard', 'employee.dashboard']],
        ['label' => 'Browse jobs', 'routes' => ['employee.jobs']],
        ['label' => 'My applications', 'routes' => ['employee.applications']],
        ['label' => 'Saved jobs', 'routes' => ['employee.saved-jobs']],
        ['label' => 'Messages / Inbox', 'routes' => ['employee.messages.inbox', 'employee.messages.index', 'employee.messages.show']],
        ['label' => 'Contracts & engagements', 'routes' => ['employee.contracts']],
        ['label' => 'Profile & resume', 'routes' => ['employee.profile']],
        ['label' => 'Account settings', 'routes' => ['employee.settings']],
    ];
@endphp

@section('content')
    <div class="section" style="display:grid;grid-template-columns:260px 1fr;gap:2rem;align-items:flex-start;">
        <aside>
            <div class="sidebar-menu">
                <p class="menu-title">Employee Menu</p>
                <ul class="menu-list">
                    @foreach ($employeeMenu as $item)
                        @php($routes = $item['routes'])
                        @php($active = request()->routeIs(...$routes))
                        <li>
                            <a wire:navigate href="{{ route($routes[0]) }}" class="menu-link {{ $active ? 'active' : '' }}">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
        <section class="glass" style="min-height:60vh;padding:1.5rem;display:flex;flex-direction:column;gap:1.5rem;">
            {{ $slot }}
        </section>
    </div>
@endsection
