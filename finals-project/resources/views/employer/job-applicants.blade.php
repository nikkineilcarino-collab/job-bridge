@extends('layouts.jobbridge')

@section('title', 'Job Applicants')

@section('content')
    <section class="section">
        <h1>Job applicants</h1>
        <p class="muted">Recent applications.</p>

        <div class="glass">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="text-align:left;color:#94a3b8;">
                        <th style="padding:0.5rem 0;">Applicant</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td style="padding:0.4rem 0;">{{ $application->applicant->user->name ?? 'Applicant' }}</td>
                            <td>{{ $application->job->title ?? 'Job' }}</td>
                            <td><span class="chip">{{ ucfirst($application->status ?? 'pending') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted" style="padding:0.75rem 0;">No applicants yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
