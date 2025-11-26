@extends('layouts.jobbridge')

@section('title', 'Support - Help Center')

@section('content')
    <section class="section glass" style="padding:1.5rem;">
        <h1 style="margin-top:0;">Help Center</h1>
        <p class="muted">A quick guide to how JobBridge works for employees and employers.</p>
        <div class="grid grid-3">
            <article class="glass">
                <h3>For employees</h3>
                <ul style="padding-left:1.1rem; color:#cbd5f5;">
                    <li>Browse roles in Live Jobs and apply instantly.</li>
                    <li>Track your application in the "My Applications" board.</li>
                    <li>Manage profile, resume, and contracts in your dashboard.</li>
                </ul>
            </article>
            <article class="glass">
                <h3>For employers</h3>
                <ul style="padding-left:1.1rem; color:#cbd5f5;">
                    <li>Post jobs, manage listings, and review applicants.</li>
                    <li>Shortlist, interview, and hire candidates with Livewire updates.</li>
                    <li>Manage contracts and communicate via Messages/Inboxes.</li>
                </ul>
            </article>
        </div>

        <div style="height:1px;background:rgba(148,163,184,0.2);margin:1.5rem 0;"></div>

        <div class="support-bottom-row" style="margin:0 auto;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;align-items:start;max-width:1000px;width:100%;">
            <article class="glass" style="padding:1rem;display:grid;gap:0.5rem;">
                <div>
                    <h3 style="margin:0;">Need more help?</h3>
                    <p class="muted" style="margin:0;">Send us a message via Support and we'll assist you.</p>
                </div>
                <a class="chip" href="{{ route('support.contact') }}"
                    style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;align-self:flex-start;">Contact support</a>
            </article>

            <article class="glass" style="padding:1rem;display:grid;gap:0.5rem;">
                <div>
                    <h3 style="margin:0;">Found a problem?</h3>
                    <p class="muted" style="margin:0;">You can report bugs or issues here so our team can fix them.</p>
                </div>
                <a class="chip" href="{{ route('support.report') }}"
                    style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;align-self:flex-start;">Report an Issue</a>
            </article>
        </div>
    </section>
@endsection
