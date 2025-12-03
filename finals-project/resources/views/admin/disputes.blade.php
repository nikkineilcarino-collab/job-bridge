@extends('layouts.jobbridge')
@php use Illuminate\Support\Str; @endphp

@section('title', 'Admin — Q & A / Reports')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:260px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3 style="margin-top:0;">Admin menu</h3>
            <ul style="list-style:none;padding-left:0;display:grid;gap:0.35rem;">
                <li><a class="menu-link" href="{{ route('admin.dashboard') }}">Operations dashboard</a></li>
                <li><a class="menu-link" href="{{ route('admin.users') }}">Users</a></li>
                <li><a class="menu-link" href="{{ route('admin.employers') }}">Jobs</a></li>
                <li><a class="menu-link" href="{{ route('admin.jobs.trashed') }}">Trashed jobs</a></li>
                <li><a class="menu-link" href="{{ route('talents') }}">Talents</a></li>
                <li><a class="menu-link" href="{{ route('admin.talents.trashed') }}">Trashed talents</a></li>
                <li><a class="menu-link active" href="{{ route('admin.disputes') }}">Q &amp; A / Reports</a></li>
                <li><a class="menu-link" href="{{ route('admin.analytics') }}">Analytics</a></li>
            </ul>
        </aside>

        <section class="glass" style="display:flex;flex-direction:column;gap:1.25rem;">
            <div>
                <h1 style="margin:0;">Q &amp; A / Reports</h1>
                <p class="muted" style="margin:0.25rem 0 0;">View and moderate inquiries and reported items.</p>
            </div>

            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
                <div class="glass" style="padding:1rem;">
                    <h3 style="margin-top:0;">Inquiries and Reports</h3>
                    <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
                        <thead>
                            <tr style="text-align:left;color:#94a3b8;">
                                <th style="padding:0.5rem;">From</th>
                                <th style="padding:0.5rem;">Type</th>
                                <th style="padding:0.5rem;">Message</th>
                                <th style="padding:0.5rem;">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($supportMessages as $message)
                                <tr style="border-top:1px solid rgba(148,163,184,0.2);">
                                    <td style="padding:0.5rem;">{{ $message->user?->name ?? ($message->name ?? 'Guest') }}</td>
                                    <td style="padding:0.5rem;">{{ ucfirst($message->type ?? 'message') }}</td>
                                    <td style="padding:0.5rem;">
                                        <details>
                                            <summary style="cursor:pointer;">{{ Str::limit($message->message, 60) }}</summary>
                                            <div style="margin-top:0.35rem;white-space:pre-wrap;">{{ $message->message }}</div>
                                        </details>
                                    </td>
                                    <td style="padding:0.5rem;">{{ optional($message->created_at)->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding:0.75rem;color:#94a3b8;">No inquiries yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div style="margin-top:1rem;">
                        {{ $supportMessages->links('pagination::default', ['pageName' => 'support_page']) }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
