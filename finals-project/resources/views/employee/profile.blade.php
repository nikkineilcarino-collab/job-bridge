@extends('layouts.jobbridge')

@section('title', 'My Profile')

@section('content')
    <section class="section">
        <h1>Profile & resume</h1>
        <p class="muted">Review your basic information.</p>

        <div class="glass" style="display:grid;gap:1rem;">
            <p style="margin:0;"><strong>Name:</strong> {{ auth()->user()->name ?? 'User' }}</p>
            <p style="margin:0;"><strong>Email:</strong> {{ auth()->user()->email ?? 'email@example.com' }}</p>
            <p class="muted" style="margin:0;">Add more profile fields here as needed.</p>
        </div>
    </section>
@endsection
