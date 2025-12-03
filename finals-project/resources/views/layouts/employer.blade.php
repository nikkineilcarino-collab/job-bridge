@extends('layouts.jobbridge')

@section('title', $title ?? 'Employer Workspace')

@php
    $employerMenu = [
        ['label' => 'Dashboard overview', 'routes' => ['employer.dashboard']],
        ['label' => 'Post a job', 'routes' => ['employer.post-job']],
        ['label' => 'Manage job listings', 'routes' => ['employer.manage-jobs']],
        ['label' => 'View applicants per job', 'routes' => ['employer.job-applicants', 'employer.job-applicants.*']],
        ['label' => 'Shortlist candidates', 'routes' => ['employer.shortlist']],
        ['label' => 'Messages / Inbox', 'routes' => ['employer.messages.inbox', 'employer.messages', 'employer.messages.show']],
        ['label' => 'Contracts & talent', 'routes' => ['employer.contracts']],
        ['label' => 'Company profile & settings', 'routes' => ['employer.profile', 'employer.settings']],
    ];
@endphp

@section('content')
    <div class="section" style="display:grid;grid-template-columns:260px 1fr;gap:2rem;align-items:flex-start;">
        <aside>
            <div class="sidebar-menu">
                <p class="menu-title">Employer Menu</p>
                <ul class="menu-list">
                    @foreach ($employerMenu as $item)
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
