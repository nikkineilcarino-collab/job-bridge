@extends('layouts.jobbridge')

@section('title', 'Company Profile')

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        <h1>Company profile</h1>
        <p class="muted">Details about your organization.</p>

        @if (session('success'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('error') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('employer.profile.update') }}" enctype="multipart/form-data" class="glass" style="display:grid;gap:1rem;padding:1.5rem;">
            @csrf
            <div style="display:grid;gap:0.5rem;">
                <label for="company_name">Company name</label>
                <input id="company_name" name="company_name" type="text" value="{{ old('company_name', $employer->company_name ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="industry">Industry</label>
                <input id="industry" name="industry" type="text" value="{{ old('industry', $employer->industry ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="company_size">Company size</label>
                <input id="company_size" name="company_size" type="text" value="{{ old('company_size', $employer->company_size ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="description">Company description</label>
                <textarea id="description" name="description" rows="3" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">{{ old('description', $employer->description ?? '') }}</textarea>
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="website">Company website</label>
                <input id="website" name="website" type="text" value="{{ old('website', $employer->website ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="hr_contact">HR contact person</label>
                <input id="hr_contact" name="hr_contact" type="text" value="{{ old('hr_contact', $employer->hr_contact ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="address">Company address</label>
                <input id="address" name="address" type="text" value="{{ old('address', $employer->address ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="logo">Company logo</label>
                <input id="logo" name="logo" type="file" accept="image/*" style="color:#e2e8f0;">
                @if ($employer->logo_path ?? false)
                    <p class="muted" style="margin:0;">Current: {{ $employer->logo_path }}</p>
                @endif
            </div>

            <button type="submit" class="primary-btn" style="width:fit-content;">Save company profile</button>
        </form>
    </section>
@endsection
