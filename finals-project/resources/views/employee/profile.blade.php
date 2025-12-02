@extends('layouts.jobbridge')

@section('title', 'My Profile')

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        <h1>Profile & resume</h1>
        <p class="muted">Update your details for better matches.</p>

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

        <form method="POST" action="{{ route('employee.profile.update') }}" enctype="multipart/form-data" class="glass" style="display:grid;gap:1rem;padding:1.5rem;">
            @csrf
            <div style="display:grid;gap:0.5rem;">
                <label for="phone">Phone number</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', auth()->user()->phone) }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="address">Location / Address</label>
                <input id="address" name="address" type="text" value="{{ old('address', auth()->user()->address) }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="bio">About me / Short bio</label>
                <textarea id="bio" name="bio" rows="3" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">{{ old('bio', auth()->user()->bio) }}</textarea>
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="links">Links (portfolio / LinkedIn / website)</label>
                <textarea id="links" name="links" rows="2" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">{{ old('links', auth()->user()->links) }}</textarea>
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="profile_photo">Profile photo</label>
                <input id="profile_photo" name="profile_photo" type="file" accept="image/*" style="color:#e2e8f0;">
                @if (auth()->user()->avatar)
                    <p class="muted" style="margin:0;">Current: {{ auth()->user()->avatar }}</p>
                @endif
            </div>

            <div style="display:grid;gap:0.5rem;">
                <label for="resume">Resume (.pdf)</label>
                <input id="resume" name="resume" type="file" accept=".pdf" style="color:#e2e8f0;">
                @if (isset($applicant) && $applicant?->resume_path)
                    <p class="muted" style="margin:0;">Current: {{ $applicant->resume_path }}</p>
                @endif
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="skills">Skills (comma separated)</label>
                <input id="skills" name="skills" type="text" value="{{ old('skills', $applicant->skills ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="education_level">Highest education level</label>
                <input id="education_level" name="education_level" type="text" value="{{ old('education_level', $applicant->education_level ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="experience_summary">Work experience summary</label>
                <textarea id="experience_summary" name="experience_summary" rows="3" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">{{ old('experience_summary', $applicant->experience_summary ?? '') }}</textarea>
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="expected_salary">Expected salary range</label>
                <input id="expected_salary" name="expected_salary" type="text" value="{{ old('expected_salary', $applicant->expected_salary ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="employment_preference">Employment preference (onsite/remote/hybrid)</label>
                <input id="employment_preference" name="employment_preference" type="text" value="{{ old('employment_preference', $applicant->employment_preference ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="languages">Languages spoken</label>
                <input id="languages" name="languages" type="text" value="{{ old('languages', $applicant->languages ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>

            <button type="submit" class="primary-btn" style="width:fit-content;">Save profile</button>
        </form>
    </section>
@endsection
