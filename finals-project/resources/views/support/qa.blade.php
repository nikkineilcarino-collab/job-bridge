@extends('layouts.jobbridge')

@section('title', 'Support - Q&A')

@section('content')
    <section class="section glass" style="padding:1.5rem;">
        <h1 style="margin-top:0;">Q&A</h1>
        <p class="muted">Answers to the most common questions about JobBridge.</p>
        <div class="section" style="margin:0;padding:0;display:grid;gap:1rem;">
            <article class="glass" style="padding:1rem;">
                <h3>How do I apply for a job?</h3>
                <p class="muted">Browse <a wire:navigate href="{{ route('jobs.live') }}">Live Jobs</a>, open a job card, and click "Apply on JobBridge." If you're not signed in as an employee, you'll be asked to register or log in.</p>
            </article>
            <article class="glass" style="padding:1rem;">
                <h3>How do employers review applicants?</h3>
                <p class="muted">Employers can visit "Manage job listings" then "View applicants" to shortlist, hire, or reject candidates in real time.</p>
            </article>
            <article class="glass" style="padding:1rem;">
                <h3>How do I update my profile?</h3>
                <p class="muted">Employees can open "Profile & resume" in their dashboard to update headlines, summaries, and upload resumes.</p>
            </article>
        </div>

        <div style="height:1px;background:rgba(148,163,184,0.2);margin:1.5rem 0;"></div>

        <div class="section" style="margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;align-items:start;max-width:1000px;width:100%;">
            <article class="glass" style="padding:1rem;display:grid;gap:0.5rem;">
                <div>
                    <h2 style="margin:0;">Got any more questions?</h2>
                    <p class="muted" style="margin:0;">Send us a message and we'll get back to you.</p>
                </div>
                <a class="chip" href="{{ route('support.contact') }}"
                    style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;align-self:flex-start;">Send Message to Us</a>
            </article>

            <article class="glass" style="padding:1rem;display:grid;gap:0.5rem;">
                <div>
                    <h2 style="margin:0;">Found a problem?</h2>
                    <p class="muted" style="margin:0;">You can report bugs or issues here so our team can fix them.</p>
                </div>
                <a class="chip" href="{{ route('support.report') }}"
                    style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;align-self:flex-start;">Report an Issue</a>
            </article>
        </div>
    </section>
@endsection
