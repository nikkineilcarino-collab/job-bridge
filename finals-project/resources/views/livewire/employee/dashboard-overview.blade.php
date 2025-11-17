<div>
    <div>
        <h1>Employee dashboard</h1>
        <p class="muted">This is your space to explore jobs, track applications, and manage your career profile.</p>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
        @foreach ($stats as $label => $value)
            <article class="glass" style="padding:1.25rem;">
                <p class="muted" style="margin:0;text-transform:uppercase;font-size:0.75rem;">{{ $label }}</p>
                <p style="font-size:2rem;margin:0.25rem 0 0;font-weight:600;">{{ $value }}</p>
            </article>
        @endforeach
    </div>

    <div class="section" style="margin:0;padding:0;display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;">
        <article class="glass" style="padding:1.25rem;">
            <h2>Recent applications</h2>
            <table style="width:100%;border-collapse:collapse;font-size:0.95rem;margin-top:0.75rem;">
                <thead>
                    <tr style="text-align:left;color:#94a3b8;">
                        <th style="padding-bottom:0.4rem;">Job title</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Last updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentApplications as $application)
                        <tr>
                            <td style="padding:0.45rem 0;">{{ $application->job?->title }}</td>
                            <td>{{ $application->job?->employer?->company_name }}</td>
                            <td><span class="chip">{{ ucfirst($application->status ?? 'pending') }}</span></td>
                            <td>{{ optional($application->updated_at)->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:0.75rem 0;">No applications yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </article>

        <article class="glass" style="padding:1.25rem;">
            <h2>Next interview</h2>
            @if ($nextInterview)
                <p style="font-size:1.35rem;margin:0.5rem 0 0;">
                    {{ $nextInterview->scheduled_time?->timezone(auth()->user()->timezone ?? config('app.timezone'))->format('M d') }}
                </p>
                <p class="muted" style="margin:0;">
                    {{ $nextInterview->scheduled_time?->format('l • g:i A') }}
                </p>
                <p style="margin-top:0.75rem;font-weight:600;">
                    {{ $nextInterview->application?->job?->employer?->company_name }}
                </p>
                <a href="#" class="chip" style="display:inline-flex;margin-top:0.75rem;">Join meeting</a>
            @else
                <p class="muted" style="margin-top:0.5rem;">No scheduled interviews yet. Keep applying to land your next chat.</p>
            @endif
        </article>
    </div>
</div>
