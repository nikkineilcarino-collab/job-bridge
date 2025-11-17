@extends('layouts.jobbridge')

@section('title', $title ?? 'Employer Workspace')

@php
    $employerMenu = [
        ['label' => 'Dashboard overview', 'route' => 'employer.dashboard'],
        ['label' => 'Post a job', 'route' => 'employer.post-job'],
        ['label' => 'Manage job listings', 'route' => 'employer.manage-jobs'],
        ['label' => 'View applicants per job', 'route' => 'employer.job-applicants'],
        ['label' => 'Shortlist candidates', 'route' => 'employer.shortlist'],
        ['label' => 'Messages / Inbox', 'route' => 'employer.messages'],
        ['label' => 'Contracts & talent', 'route' => 'employer.contracts'],
        ['label' => 'Billing & payments', 'route' => 'employer.billing'],
        ['label' => 'Company profile & settings', 'route' => 'employer.profile'],
    ];

    $isActive = fn ($item) => request()->routeIs($item['route']);
@endphp

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;align-items:flex-start;">
        <aside class="glass" style="height:fit-content;">
            <h3>Employer Menu</h3>
            <ul style="list-style:none;padding-left:0;display:flex;flex-direction:column;gap:0.5rem;">
                @foreach ($employerMenu as $item)
                    @php($active = $isActive($item))
                    <li>
                        <a wire:navigate href="{{ route($item['route']) }}"
                            style="display:block;padding:0.6rem 0.85rem;border-radius:0.65rem;font-weight:500;
                            color:{{ $active ? '#fff' : '#cbd5f5' }};
                            background:{{ $active ? 'linear-gradient(90deg, #ff8f24, #3a86ff)' : 'transparent' }};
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
