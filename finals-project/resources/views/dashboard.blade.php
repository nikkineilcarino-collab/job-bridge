@extends('layouts.jobbridge')

@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'JobBridge Dashboard')

@section('content')
    <section class="section">
        <h2>Operations overview</h2>
        <div class="grid grid-3">
            @foreach ($metrics as $label => $value)
                <article class="glass">
                    <p class="muted" style="text-transform:uppercase; font-size:0.75rem;">{{ Str::headline($label) }}</p>
                    <h3 style="font-size:2.4rem; margin:0.5rem 0;">{{ number_format($value) }}</h3>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div style="display:flex; flex-wrap:wrap; gap:2rem;">
            <article class="glass" style="flex:1; min-width:260px;">
                <h3>Application pipeline</h3>
                <ul style="list-style:none; padding:0; margin:0;">
                    @foreach ($pipeline as $status => $total)
                        <li style="margin-bottom:0.85rem; display:flex; justify-content:space-between;">
                            <span>{{ ucfirst($status) }}</span>
                            <span class="chip">{{ $total }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
            <article class="glass" style="flex:2; min-width:320px;">
                <h3>Recent applications</h3>
                <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                    <thead>
                        <tr style="text-align:left; color:#94a3b8;">
                            <th style="padding-bottom:0.5rem;">Applicant</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentApplications as $application)
                            <tr>
                                <td style="padding:0.4rem 0;">{{ $application->applicant->user->name }}</td>
                                <td>{{ $application->job->title }}</td>
                                <td><span class="chip">{{ ucfirst($application->status) }}</span></td>
                                <td>{{ $application->updated_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </article>
        </div>
    </section>

    <section class="section">
        <h2>Skill heatmap</h2>
        <div class="grid grid-3">
            @foreach ($skills as $skill)
                <article class="glass">
                    <h3>{{ $skill->name }}</h3>
                    <p class="muted">{{ $skill->jobs_count }} jobs • {{ $skill->applicants_count }} applicants</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
