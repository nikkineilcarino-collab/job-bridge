@extends('layouts.jobbridge')

@section('title', 'Admin • Jobs')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:260px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3 style="margin-top:0;">Admin menu</h3>
            <ul style="list-style:none;padding-left:0;display:grid;gap:0.35rem;">
                <li><a class="menu-link" href="{{ route('admin.dashboard') }}">Operations dashboard</a></li>
                <li><a class="menu-link" href="{{ route('admin.users') }}">Users</a></li>
                <li><a class="menu-link active" href="{{ route('admin.employers') }}">Jobs</a></li>
                <li><a class="menu-link" href="{{ route('admin.jobs.trashed') }}">Trashed jobs</a></li>
                <li><a class="menu-link" href="{{ route('talents') }}">Talents</a></li>
                <li><a class="menu-link" href="{{ route('admin.talents.trashed') }}">Trashed talents</a></li>
                <li><a class="menu-link" href="{{ route('admin.disputes') }}">Q &amp; A / Reports</a></li>
                <li><a class="menu-link" href="{{ route('admin.analytics') }}">Analytics</a></li>
            </ul>
        </aside>

        <section class="glass" style="display:flex;flex-direction:column;gap:1.25rem;">
            <div>
                <h1 style="margin:0;">Jobs</h1>
                <p class="muted" style="margin:0.25rem 0 0;">List of employer accounts and open jobs.</p>
            </div>

            <div class="glass" style="padding:1rem;">
                <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
                    <thead>
                        <tr style="text-align:left;color:#94a3b8;">
                            <th style="padding:0.5rem;">Company</th>
                            <th style="padding:0.5rem;">Contact email</th>
                            <th style="padding:0.5rem;">Industry</th>
                            <th style="padding:0.5rem;">Open jobs</th>
                            <th style="padding:0.5rem;">Updated</th>
                            <th style="padding:0.5rem;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employers as $employer)
                            <tr style="border-top:1px solid rgba(148,163,184,0.2);">
                                <td style="padding:0.5rem;">{{ $employer->company_name ?? 'Company' }}</td>
                                <td style="padding:0.5rem;">{{ $employer->contact_email ?? $employer->user?->email ?? '—' }}</td>
                                <td style="padding:0.5rem;">{{ $employer->industry ?? '—' }}</td>
                                <td style="padding:0.5rem;">{{ $employer->open_jobs_count ?? 0 }}</td>
                                <td style="padding:0.5rem;">{{ optional($employer->updated_at)->diffForHumans() }}</td>
                                <td style="padding:0.5rem;display:flex;gap:0.35rem;flex-wrap:wrap;">
                                    <a class="chip" href="{{ route('admin.jobs', ['employer' => $employer->id]) }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Jobs</a>
                                    <form method="POST" action="{{ route('admin.talents.destroy', $employer->id) }}" style="margin:0;" onsubmit="return confirm('Remove this employer?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="chip" style="border:none;background:rgba(248,113,113,0.18);color:#fecdd3;cursor:pointer;">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="margin-top:1rem; display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
                    <span class="muted" style="font-size:0.9rem;">
                        Page {{ $employers->currentPage() }} of {{ $employers->lastPage() }} —
                        Showing {{ $employers->firstItem() }} to {{ $employers->lastItem() }} of {{ $employers->total() }} results
                    </span>
                    {{ $employers->links('pagination::simple-default') }}
                </div>
            </div>
        </section>
    </div>
@endsection
