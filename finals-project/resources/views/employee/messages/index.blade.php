@extends('layouts.jobbridge')

@section('title', 'Messages')

@section('content')
    <section class="section">
        <h1>Messages / Inbox</h1>
        <p class="muted">Conversations for your applications.</p>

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

        @if ($applications->isEmpty())
            <div class="glass">
                <p class="muted" style="margin:0;">No conversations yet.</p>
            </div>
        @else
            <div class="glass" style="overflow-x:auto;padding:1.25rem;">
                <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
                    <thead>
                        <tr style="text-align:left;color:#94a3b8;">
                            <th style="padding-bottom:0.5rem;">Job</th>
                            <th>Company</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $application)
                            <tr>
                                <td style="padding:0.5rem 0;">{{ $application->job->title ?? 'Job' }}</td>
                                <td>{{ $application->job->employer->company_name ?? 'Company' }}</td>
                                <td>
                                    <a class="chip" href="{{ route('employee.messages.show', $application) }}">View conversation</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
