@extends('layouts.jobbridge')

@section('title', 'Edit Contract')

@section('content')
    <section class="section" style="max-width:720px;margin:0 auto;">
        <h1>Edit contract</h1>
        <p class="muted">Update role, dates, salary, and status.</p>

        @if (session('error'))
            <div class="glass" style="margin-bottom:1rem;">
                <p style="margin:0;font-weight:600;">{{ session('error') }}</p>
            </div>
        @endif

        <div class="glass" style="padding:1.25rem;border-radius:18px;">
            <form method="POST" action="{{ route('employer.contracts.update', $contract) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="muted" style="font-weight:600;">Role title</label>
                    <input type="text" name="role_title" value="{{ old('role_title', $contract->role_title) }}"
                           style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                    @error('role_title') <p class="muted" style="color:#fca5a5;">{{ $message }}</p> @enderror
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0.75rem;">
                    <div>
                        <label class="muted" style="font-weight:600;">Salary / Rate</label>
                        <input type="text" name="rate" value="{{ old('rate', $contract->rate ?? $contract->job->salary_range) }}"
                               style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                        @error('rate') <p class="muted" style="color:#fca5a5;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="muted" style="font-weight:600;">Rate type</label>
                        <input type="text" name="rate_type" value="{{ old('rate_type', $contract->rate_type ?? 'salary') }}"
                               style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                        @error('rate_type') <p class="muted" style="color:#fca5a5;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0.75rem;">
                    <div>
                        <label class="muted" style="font-weight:600;">Start date</label>
                        <input type="date" name="start_date" value="{{ old('start_date', optional($contract->start_date)->format('Y-m-d')) }}"
                               style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.65rem;font:inherit;">
                        @error('start_date') <p class="muted" style="color:#fca5a5;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="muted" style="font-weight:600;">End date</label>
                        <input type="date" name="end_date" value="{{ old('end_date', optional($contract->end_date)->format('Y-m-d')) }}"
                               style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.65rem;font:inherit;">
                        @error('end_date') <p class="muted" style="color:#fca5a5;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="muted" style="font-weight:600;">Status</label>
                    <select name="status" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">
                        @foreach (['draft','active','completed','cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $contract->status ?? 'draft') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="muted" style="color:#fca5a5;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="muted" style="font-weight:600;">Notes</label>
                    <textarea name="notes" rows="3" style="width:100%;border-radius:12px;border:1px solid rgba(148,163,184,0.35);background:#0b1220;color:#e2e8f0;padding:0.75rem;font:inherit;">{{ old('notes', $contract->notes) }}</textarea>
                    @error('notes') <p class="muted" style="color:#fca5a5;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                    <a href="{{ route('employer.contracts') }}" class="chip" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Cancel</a>
                    <button type="submit" class="primary-btn">Save contract</button>
                </div>
            </form>
        </div>
    </section>
@endsection
