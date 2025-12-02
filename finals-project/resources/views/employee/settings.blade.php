@extends('layouts.jobbridge')

@section('title', 'Account Settings')

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        <h1>Account settings</h1>
        <p class="muted">Manage your preferences and privacy.</p>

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

        <form method="POST" action="{{ route('employee.settings.update') }}" class="glass" style="display:grid;gap:1rem;padding:1.5rem;">
            @csrf

            <h3>Job Preferences</h3>
            <div style="display:grid;gap:0.5rem;">
                <label for="preferred_roles">Preferred roles</label>
                <input id="preferred_roles" name="preferred_roles" type="text" value="{{ old('preferred_roles', $applicant->preferred_roles ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="preferred_locations">Preferred job locations</label>
                <input id="preferred_locations" name="preferred_locations" type="text" value="{{ old('preferred_locations', $applicant->preferred_locations ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div>
                <p style="margin:0;font-weight:600;">Employment types</p>
                @foreach (['full-time' => 'Full-time', 'part-time' => 'Part-time', 'contract' => 'Contract', 'internship' => 'Internship'] as $key => $label)
                    <label style="display:inline-flex;align-items:center;gap:0.35rem;margin-right:1rem;">
                        <input type="checkbox" name="employment_types[]" value="{{ $key }}" {{ str_contains($applicant->employment_types ?? '', $key) ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="work_setup_preference">Work setup preference</label>
                <input id="work_setup_preference" name="work_setup_preference" type="text" value="{{ old('work_setup_preference', $applicant->work_setup_preference ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
            </div>
            <div style="display:flex;gap:1rem;">
                <div style="flex:1;display:grid;gap:0.5rem;">
                    <label for="expected_salary_min">Expected salary min</label>
                    <input id="expected_salary_min" name="expected_salary_min" type="number" value="{{ old('expected_salary_min', $applicant->expected_salary_min ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                </div>
                <div style="flex:1;display:grid;gap:0.5rem;">
                    <label for="expected_salary_max">Expected salary max</label>
                    <input id="expected_salary_max" name="expected_salary_max" type="number" value="{{ old('expected_salary_max', $applicant->expected_salary_max ?? '') }}" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                </div>
            </div>
            <div style="display:grid;gap:0.5rem;">
                <label for="job_alert_frequency">Job alert frequency</label>
                <select id="job_alert_frequency" name="job_alert_frequency" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                    @foreach (['weekly' => 'Weekly', 'twice-a-month' => 'Twice a Month', 'monthly' => 'Monthly', 'off' => 'Off'] as $key => $label)
                        <option value="{{ $key }}" {{ ($applicant->job_alert_frequency ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <h3>Privacy</h3>
            <div style="display:grid;gap:0.5rem;">
                <label for="profile_visibility">Profile visibility</label>
                <select id="profile_visibility" name="profile_visibility" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                    @foreach (['public' => 'Public', 'employers' => 'Employers only', 'private' => 'Private'] as $key => $label)
                        <option value="{{ $key }}" {{ ($applicant->profile_visibility ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:inline-flex;align-items:center;gap:0.35rem;margin-right:1rem;">
                    <input type="checkbox" name="resume_visibility" value="1" {{ ($applicant->resume_visibility ?? false) ? 'checked' : '' }}>
                    <span>Show my resume to employers</span>
                </label>
            </div>
            <div>
                <label style="display:inline-flex;align-items:center;gap:0.35rem;margin-right:1rem;">
                    <input type="checkbox" name="contactable_by_employers" value="1" {{ ($applicant->contactable_by_employers ?? false) ? 'checked' : '' }}>
                    <span>Allow employers to contact me</span>
                </label>
            </div>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <label style="display:inline-flex;align-items:center;gap:0.35rem;">
                    <input type="checkbox" name="notify_application_updates" value="1" {{ ($applicant->notify_application_updates ?? false) ? 'checked' : '' }}>
                    <span>Application updates</span>
                </label>
                <label style="display:inline-flex;align-items:center;gap:0.35rem;">
                    <input type="checkbox" name="notify_new_messages" value="1" {{ ($applicant->notify_new_messages ?? false) ? 'checked' : '' }}>
                    <span>New messages</span>
                </label>
                <label style="display:inline-flex;align-items:center;gap:0.35rem;">
                    <input type="checkbox" name="notify_new_matches" value="1" {{ ($applicant->notify_new_matches ?? false) ? 'checked' : '' }}>
                    <span>New matches</span>
                </label>
            </div>

            <h3>Security</h3>
            <div>
                <label style="display:inline-flex;align-items:center;gap:0.35rem;">
                    <input type="checkbox" name="two_factor_enabled" value="1" {{ ($applicant->two_factor_enabled ?? false) ? 'checked' : '' }}>
                    <span>Enable two-step verification (toggle)</span>
                </label>
            </div>

            <button type="submit" class="primary-btn" style="width:fit-content;">Save settings</button>
        </form>
    </section>
@endsection
