<div>
    <div>
        <h1>Employer dashboard</h1>
        <p class="muted">This is where job creators see their stats, applicants, and billing info.</p>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
        @foreach ($stats as $label => $value)
            <article class="glass" style="padding:1.25rem;">
                <p class="muted" style="margin:0;text-transform:uppercase;font-size:0.75rem;">{{ $label }}</p>
                <p style="font-size:2rem;margin:0.25rem 0 0;font-weight:600;">{{ $value }}</p>
            </article>
        @endforeach
    </div>

    <div class="section" style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;margin:0;padding:0;">
        <article class="glass" style="padding:1.25rem;">
            <h2>Recent applicants</h2>
            <table style="width:100%;border-collapse:collapse;font-size:0.95rem;margin-top:0.75rem;">
                <thead>
                    <tr style="text-align:left;color:#94a3b8;">
                        <th style="padding-bottom:0.5rem;">Name</th>
                        <th>Job</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentApplicants as $application)
                        <tr>
                            <td style="padding:0.5rem 0;">{{ $application->applicant?->user?->name }}</td>
                            <td>{{ $application->job?->title }}</td>
                            <td>{{ optional($application->created_at)->format('M d') }}</td>
                            <td><span class="chip">{{ ucfirst($application->status ?? 'pending') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:0.75rem 0;">No applicants yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </article>

        <article class="glass" style="padding:1.25rem;">
            <h2>Jobs needing attention</h2>
            <ul style="list-style:none;padding-left:0;margin:0;display:grid;gap:0.75rem;">
                @forelse ($jobsNeedingAttention as $job)
                    <li>
                        <strong>{{ $job->title }}</strong>
                        <p class="muted" style="margin:0.15rem 0 0;">{{ $job->applications_count }} applicants •
                            status: {{ ucfirst($job->status) }}</p>
                    </li>
                @empty
                    <li class="muted">All roles look healthy.</li>
                @endforelse
            </ul>
        </article>
    </div>
</div>
