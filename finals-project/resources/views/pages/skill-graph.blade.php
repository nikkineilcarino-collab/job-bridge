@extends('layouts.jobbridge')

@section('title', 'JobBridge Skill Graph')

@section('content')
    <section class="section">
        <h1 style="margin-bottom:0.5rem;">Skills & Role Insights</h1>
        <p class="muted" style="margin:0;">Live view of in-demand skills, trending roles, and hiring velocity.</p>
    </section>

    <section class="section grid grid-3">
        @forelse ($skills as $skill)
            <article class="glass">
                <div class="chip">{{ $skill->category ?? 'General' }}</div>
                <h3 style="margin:0.5rem 0 0;">{{ $skill->name }}</h3>
                <p class="muted" style="margin:0.4rem 0 0;">Open jobs: {{ $skill->jobs_count }}</p>
                <p class="muted" style="margin:0;">Tagged candidates: {{ $skill->applicants_count }}</p>
            </article>
        @empty
            <article class="glass">
                <p class="muted" style="margin:0;">No skill data yet. Seed the database to see insights.</p>
            </article>
        @endforelse
    </section>

    <section class="section" style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
        <article class="glass">
            <h2 style="margin:0 0 0.5rem 0;">Trending roles</h2>
            <p class="muted" style="margin:0 0 1rem 0;">Top titles by open roles and hires.</p>
            @if ($roles->isEmpty())
                <p class="muted" style="margin:0;">No role data yet.</p>
            @else
                <ul style="list-style:none;padding:0;margin:0;display:grid;gap:0.6rem;">
                    @foreach ($roles as $role)
                        <li class="glass" style="padding:0.75rem;display:grid;gap:0.25rem;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <strong>{{ $role->title }}</strong>
                                <span class="chip">Open: {{ $role->openings }}</span>
                            </div>
                            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                                <span class="chip">Hired: {{ $role->hires }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>

        <article class="glass">
            <h2 style="margin:0 0 0.5rem 0;">Hiring velocity</h2>
            <p class="muted" style="margin:0 0 1rem 0;">Active jobs vs hires (seed data).</p>
            <div style="display:grid;gap:0.6rem;">
                <div>
                    <p style="margin:0;display:flex;justify-content:space-between;">
                        <span class="muted">Active jobs</span><strong>{{ $velocity['active_jobs'] }}</strong>
                    </p>
                    <div style="height:10px;background:rgba(255,255,255,0.08);border-radius:999px;">
                        @php
                            $total = max(1, $velocity['active_jobs'] + $velocity['hires']);
                            $activePct = round(($velocity['active_jobs'] / $total) * 100);
                        @endphp
                        <div style="width:{{ $activePct }}%;height:100%;background:linear-gradient(90deg,#3a86ff,#8257e5);border-radius:999px;"></div>
                    </div>
                </div>
                <div>
                    <p style="margin:0;display:flex;justify-content:space-between;">
                        <span class="muted">Hires</span><strong>{{ $velocity['hires'] }}</strong>
                    </p>
                    <div style="height:10px;background:rgba(255,255,255,0.08);border-radius:999px;">
                        @php
                            $hirePct = round(($velocity['hires'] / max(1, $velocity['active_jobs'] + $velocity['hires'])) * 100);
                        @endphp
                        <div style="width:{{ $hirePct }}%;height:100%;background:linear-gradient(90deg,#ff8f24,#8257e5);border-radius:999px;"></div>
                    </div>
                </div>
            </div>
        </article>
    </section>
@endsection

