@extends('layouts.jobbridge')

@section('title', 'Register - JobBridge')

@section('content')
    <section class="section" style="min-height:70vh; display:flex; align-items:center; justify-content:center;">
        <div style="width:min(500px,100%);">
            <div style="text-align:center; margin-bottom:1.5rem;">
                <img src="{{ asset('images/jobbridge-logo.png') }}" alt="JobBridge" style="height:56px; width:auto; object-fit:contain; display:block; margin:0 auto 0.75rem;">
                <h1 style="margin:0; font-size:1.8rem;">Create your JobBridge account</h1>
                <p class="muted" style="margin-top:0.5rem;">Sign up with the same dark gradient experience as the homepage.</p>
            </div>

            <div class="glass" style="padding:1.9rem; border-radius:18px;">
                <form method="POST" action="{{ route('register') }}" style="display:grid; gap:1rem;">
                    @csrf

                    <div style="display:grid; gap:0.35rem;">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                               style="padding:0.75rem 0.9rem; border-radius:12px; border:1px solid rgba(148,163,184,0.35); background:rgba(5,8,20,0.35); color:#f8fafc;">
                        @error('name')
                            <p class="muted" style="color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:grid; gap:0.35rem;">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               style="padding:0.75rem 0.9rem; border-radius:12px; border:1px solid rgba(148,163,184,0.35); background:rgba(5,8,20,0.35); color:#f8fafc;">
                        @error('email')
                            <p class="muted" style="color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:grid; gap:0.35rem;">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               style="padding:0.75rem 0.9rem; border-radius:12px; border:1px solid rgba(148,163,184,0.35); background:rgba(5,8,20,0.35); color:#f8fafc;">
                        @error('password')
                            <p class="muted" style="color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:grid; gap:0.35rem;">
                        <label for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               style="padding:0.75rem 0.9rem; border-radius:12px; border:1px solid rgba(148,163,184,0.35); background:rgba(5,8,20,0.35); color:#f8fafc;">
                        @error('password_confirmation')
                            <p class="muted" style="color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="primary-btn" style="width:100%; text-align:center;">
                        Create account
                    </button>
                </form>

                <p class="muted" style="text-align:center; margin-top:1rem;">
                    Already have an account?
                    <a href="{{ route('login') }}" class="chip" style="margin-left:0.35rem;">Log in</a>
                </p>
            </div>
        </div>
    </section>
@endsection
