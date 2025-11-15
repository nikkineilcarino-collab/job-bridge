@extends('layouts.jobbridge')

@section('title', 'Admin Control Center')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:260px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3>Admin Controls</h3>
            <ul style="list-style:none;padding-left:0;">
                <li><a href="#">User management</a></li>
                <li><a href="#">Employer profiles</a></li>
                <li><a href="#">Employee profiles</a></li>
                <li><a href="#">Job posts</a></li>
                <li><a href="#">Reports & complaints</a></li>
                <li><a href="#">Transactions & payments</a></li>
                <li><a href="#">Site-wide analytics</a></li>
                <li><a href="#">Content moderation</a></li>
                <li><a href="#">System settings</a></li>
                <li><a href="#">Export data (CSV)</a></li>
            </ul>
        </aside>
        <section class="glass">
            <h1>Administrator dashboard</h1>
            <p class="muted">
                Monitor users, jobs, disputes, and payment activity from this control panel. Each section above can link
                to dedicated screens as we flesh out functionality.
            </p>
        </section>
    </div>
@endsection
