@extends('layouts.jobbridge')

@section('title', 'Login - JobBridge')

@section('content')
    <section class="section" style="min-height:70vh; display:flex; align-items:center; justify-content:center;">
        <div style="width:min(480px,100%);">
            <div style="text-align:center; margin-bottom:1.5rem;">
                <img src="{{ asset('images/jobbridge-logo.png') }}" alt="JobBridge" style="height:56px; width:auto; object-fit:contain; display:block; margin:0 auto 0.75rem;">
                <h1 style="margin:0; font-size:1.75rem;">Log in to your account</h1>
                <p class="muted" style="margin-top:0.5rem;">Access JobBridge with the same look and feel as the homepage.</p>
            </div>

            <div class="glass" style="padding:1.75rem; border-radius:18px;">
                @if (session('status'))
                    <p class="chip" style="display:block; text-align:center; margin-bottom:1rem;">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('login') }}" style="display:grid; gap:1rem;">
                    @csrf

                    <div style="display:grid; gap:0.35rem;">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                               style="padding:0.75rem 0.9rem; border-radius:12px; border:1px solid rgba(148,163,184,0.35); background:rgba(5,8,20,0.35); color:#f8fafc;">
                        @error('email')
                            <p class="muted" style="color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:grid; gap:0.35rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <label for="password">Password</label>
                            <a href="{{ route('password.request') }}" class="muted" style="font-size:0.9rem;">Forgot password?</a>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               style="padding:0.75rem 0.9rem; border-radius:12px; border:1px solid rgba(148,163,184,0.35); background:rgba(5,8,20,0.35); color:#f8fafc;">
                        @error('password')
                            <p class="muted" style="color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <input id="remember_me" type="checkbox" name="remember"
                               style="width:18px; height:18px; accent-color:#8257e5; border-radius:6px; border:1px solid rgba(148,163,184,0.45);">
                        <label for="remember_me" class="muted">Remember me</label>
                    </div>

                    <button type="submit" class="primary-btn" style="width:100%; text-align:center;">
                        Log in
                    </button>

                    <div style="text-align:center; margin-top:0.75rem;">
                        <span class="muted">Don’t have an account?</span>
                        <a href="{{ route('register') }}" class="chip" style="margin-left:0.35rem; background:rgba(255,255,255,0.08); border:1px solid rgba(148,163,184,0.25); color:#fff;">
                            Create account
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
