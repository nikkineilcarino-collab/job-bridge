@extends('layouts.jobbridge')

@section('title', 'Support • Contact')

@section('content')
    <section class="section glass" style="padding:1.5rem;max-width:860px;margin:auto;">
        <h1 style="margin-top:0;">{{ $type === 'report' ? 'Report an Issue' : 'Send a Message to Support' }}</h1>
        <p class="muted">Fill out the form below and our admins will get back to you.</p>

        <form method="POST" action="{{ route('support.send') }}" class="glass" style="padding:1rem;display:grid;gap:0.85rem;">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <label>
                Name
                <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                    style="width:100%;padding:0.75rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </label>
            <label>
                Email
                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                    style="width:100%;padding:0.75rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </label>
            <label>
                Subject
                <input type="text" name="subject" value="{{ old('subject') }}" required
                    style="width:100%;padding:0.75rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            </label>
            <label>
                Message
                <textarea name="message" rows="5" required
                    style="width:100%;padding:0.75rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">{{ old('message') }}</textarea>
            </label>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <button type="submit" class="chip" style="border:none;background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">Send</button>
                @if (session('status'))
                    <span class="chip" style="background:rgba(16,185,129,0.25);color:#fff;">{{ session('status') }}</span>
                @endif
            </div>
        </form>
    </section>
@endsection
