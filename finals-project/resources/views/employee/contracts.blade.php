@extends('layouts.jobbridge')

@section('title', 'Contracts')

@section('content')
    <section class="section">
        <h1>Contracts & engagements</h1>
        <p class="muted">Track active and completed work.</p>

        <div class="glass">
            @forelse ($contracts as $contract)
                <div style="padding:1rem 0;border-bottom:1px solid rgba(148,163,184,0.25);">
                    <p style="margin:0;font-weight:600;">{{ $contract['title'] ?? 'Contract' }}</p>
                    <p class="muted" style="margin:0.25rem 0 0;">Status: {{ $contract['status'] ?? 'In review' }}</p>
                </div>
            @empty
                <p class="muted" style="margin:0;">No contracts yet.</p>
            @endforelse
        </div>
    </section>
@endsection
