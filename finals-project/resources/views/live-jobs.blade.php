@extends('layouts.jobbridge')

@section('title', 'Live Jobs')

@section('content')
    @php
        /** @var \Illuminate\Support\Collection|\Illuminate\Pagination\LengthAwarePaginator $jobs */
        $jobs = $jobs ?? collect();
    @endphp

    <section class="section">
        <h1>Live jobs</h1>
        <p class="muted">Discover open roles and apply directly.</p>

        <form method="GET" action="{{ route('jobs.live') }}" style="margin:1rem 0 1.5rem;display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
            <input
                type="text"
                name="keyword"
                value="{{ $filters['keyword'] ?? '' }}"
                placeholder="Search roles or keywords"
                style="flex:2;min-width:220px;padding:0.65rem 0.9rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:rgba(5,8,20,0.35);color:#fff;"
            >
            <input
                type="text"
                name="location"
                value="{{ $filters['location'] ?? '' }}"
                placeholder="Location"
                style="flex:1;min-width:180px;padding:0.65rem 0.9rem;border-radius:0.85rem;border:1px solid rgba(148,163,184,0.35);background:rgba(5,8,20,0.35);color:#fff;"
            >
            <select name="employment_type" class="bridge-select" style="min-width:170px;background:rgba(12,18,35,0.9);color:#e2e8f0;border:1px solid rgba(148,163,184,0.5);border-radius:0.85rem;padding:0.55rem 0.8rem;">
                <option value="">Any type</option>
                <option value="full_time" @selected(($filters['employment_type'] ?? '') === 'full_time')>Full time</option>
                <option value="part_time" @selected(($filters['employment_type'] ?? '') === 'part_time')>Part time</option>
                <option value="contract" @selected(($filters['employment_type'] ?? '') === 'contract')>Contract</option>
                <option value="internship" @selected(($filters['employment_type'] ?? '') === 'internship')>Internship</option>
            </select>
            <select name="work_setup" class="bridge-select" style="min-width:150px;background:rgba(12,18,35,0.9);color:#e2e8f0;border:1px solid rgba(148,163,184,0.5);border-radius:0.85rem;padding:0.55rem 0.8rem;">
                <option value="">Any mode</option>
                <option value="onsite" @selected(($filters['work_setup'] ?? '') === 'onsite')>On-site</option>
                <option value="remote" @selected(($filters['work_setup'] ?? '') === 'remote')>Remote</option>
                <option value="hybrid" @selected(($filters['work_setup'] ?? '') === 'hybrid')>Hybrid</option>
            </select>
            <button type="submit" class="chip" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;border:none;cursor:pointer;">
                Search
            </button>
            <a href="{{ route('jobs.live') }}" class="chip" style="background:rgba(255,255,255,0.08);">Reset</a>
        </form>

        @if ($jobs->isEmpty())
            <div class="glass">
                <p class="muted" style="margin:0;">No live jobs available right now.</p>
            </div>
        @else
            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
                @foreach ($jobs as $job)
                    <article class="glass">
                        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.35rem;">
                            @if ($job->employer->logo_path ?? false)
                                <img src="{{ asset('storage/'.$job->employer->logo_path) }}" alt="Company logo" style="height:36px;width:36px;object-fit:contain;border-radius:10px;">
                            @endif
                            <div>
                                <h3 style="margin:0;">{{ $job->title }}</h3>
                                <p class="muted" style="margin:0.25rem 0 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
                            </div>
                        </div>
                        <p class="muted" style="margin:0;">{{ $job->location ?? 'Location not specified' }}</p>
                        <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
                        @if (!empty($job->salary_range))
                            <p class="muted" style="margin:0;">Salary: {{ $job->salary_range }}</p>
                        @endif
                        <p style="font-size:0.95rem;margin-top:0.75rem;">{{ \Illuminate\Support\Str::limit($job->description, 120) }}</p>
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;margin-top:0.75rem;">
                            @guest
                                <a class="chip" href="{{ route('register') }}" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">Create account to apply</a>
                                <a class="chip" href="{{ route('login') }}">Login</a>
                            @else
                                @if (auth()->user()->hasRole('admin'))
                                    <a class="chip" href="{{ route('admin.jobs.show', $job->id) }}" style="background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.25);">Admin: review/takedown</a>
                                @elseif (! auth()->user()->isEmployer())
                                    @php $isSaved = in_array($job->id, $savedJobIds ?? []); @endphp
                                    <a class="chip" href="{{ route('employee.jobs.show', $job->id) }}" style="background:linear-gradient(90deg,#3a86ff,#8257e5);color:#fff;">View & Apply</a>
                                    <form method="POST" action="{{ $isSaved ? route('employee.saved-jobs.destroy', $job->id) : route('employee.saved-jobs.store', $job->id) }}" style="margin:0;">
                                        @csrf
                                        @if ($isSaved)
                                            @method('DELETE')
                                            <button type="submit" class="chip" style="background:rgba(34,197,94,0.18);color:#bbf7d0;border:none;cursor:pointer;">
                                                Saved
                                            </button>
                                        @else
                                            <button type="submit" class="chip" style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(148,163,184,0.3);cursor:pointer;">
                                                Save job
                                            </button>
                                        @endif
                                    </form>
                                @else
                                    <span class="chip" style="opacity:0.65;">Employer view</span>
                                @endif
                            @endguest
                        </div>
                    </article>
                @endforeach
            </div>

            @if (method_exists($jobs, 'hasPages') && $jobs->hasPages())
                <div class="section" style="margin-top:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                    <div class="muted">
                        Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} results
                    </div>
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                        @if ($jobs->onFirstPage())
                            <span class="chip" style="opacity:0.5;cursor:not-allowed;">Previous</span>
                        @else
                            <a class="chip" href="{{ $jobs->previousPageUrl() }}">Previous</a>
                        @endif

                        @if ($jobs->hasMorePages())
                            <a class="chip" href="{{ $jobs->nextPageUrl() }}">Next</a>
                        @else
                            <span class="chip" style="opacity:0.5;cursor:not-allowed;">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </section>
@endsection
