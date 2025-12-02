@extends('layouts.jobbridge')

@section('title', 'Company Profile')

@section('content')
    <section class="section">
        <h1>Company profile</h1>
        <p class="muted">Details about your organization.</p>

        <div class="glass" style="display:grid;gap:1rem;">
            <p style="margin:0;"><strong>Company:</strong> {{ $employer->company_name ?? 'Your company' }}</p>
            <p style="margin:0;"><strong>Owner:</strong> {{ $employer->user->name ?? 'Account owner' }}</p>
            <p class="muted" style="margin:0;">Add more profile fields here as needed.</p>
        </div>
    </section>
@endsection
