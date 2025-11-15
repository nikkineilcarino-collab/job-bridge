@extends('layouts.jobbridge')

@section('title', 'My JobBridge Workspace')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3>Employee Menu</h3>
            <ul style="list-style:none;padding-left:0;">
                <li><a href="#">Dashboard overview</a></li>
                <li><a href="#">Browse jobs</a></li>
                <li><a href="#">My applications</a></li>
                <li><a href="#">Saved jobs</a></li>
                <li><a href="#">Messages / Inbox</a></li>
                <li><a href="#">Contracts & engagements</a></li>
                <li><a href="#">Earnings & payouts</a></li>
                <li><a href="#">Profile & resume</a></li>
                <li><a href="#">Account settings</a></li>
            </ul>
        </aside>
        <section class="glass">
            <h1>Employee dashboard</h1>
            <p class="muted">Track your proposals, interviews, saved gigs, and payouts here.</p>
        </section>
    </div>
@endsection
