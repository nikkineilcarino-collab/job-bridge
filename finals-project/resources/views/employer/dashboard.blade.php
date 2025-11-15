@extends('layouts.jobbridge')

@section('title', 'Employer Workspace')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3>Employer Menu</h3>
            <ul style="list-style:none;padding-left:0;">
                <li><a href="#">Dashboard overview</a></li>
                <li><a href="#">Post a job</a></li>
                <li><a href="#">Manage job listings</a></li>
                <li><a href="#">View applicants per job</a></li>
                <li><a href="#">Shortlist candidates</a></li>
                <li><a href="#">Messages / Inbox</a></li>
                <li><a href="#">Contracts & talent</a></li>
                <li><a href="#">Billing & payments</a></li>
                <li><a href="#">Company profile & settings</a></li>
            </ul>
        </aside>
        <section class="glass">
            <h1>Employer dashboard</h1>
            <p class="muted">This is where job creators see their stats, applicants, and billing info.</p>
        </section>
    </div>
@endsection
