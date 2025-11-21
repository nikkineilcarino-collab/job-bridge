@extends('layouts.jobbridge')

@section('title', 'Support • Q&A')

@section('content')
    <section class="section glass" style="padding:1.5rem;">
        <h1 style="margin-top:0;">Q&A</h1>
        <p class="muted">Answers to the most common questions about JobBridge.</p>
        <div class="section" style="margin:0;padding:0;display:grid;gap:1rem;">
            <article class="glass" style="padding:1rem;">
                <h3>How do I apply for a job?</h3>
                <p class="muted">Browse <a wire:navigate href="{{ route('jobs.live') }}">Live Jobs</a>, open a job card, and click “Apply on JobBridge.” If you’re not signed in as an employee, you’ll be asked to register or log in.</p>
            </article>
            <article class="glass" style="padding:1rem;">
                <h3>How do employers review applicants?</h3>
                <p class="muted">Employers can visit “Manage job listings” then “View applicants” to shortlist, hire, or reject candidates in real time.</p>
            </article>
            <article class="glass" style="padding:1rem;">
                <h3>How do I update my profile?</h3>
                <p class="muted">Employees can open “Profile & resume” in their dashboard to update headlines, summaries, and upload resumes.</p>
            </article>
        </div>
    </section>
@endsection
