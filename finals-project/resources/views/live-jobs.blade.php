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

        @if ($jobs->isEmpty())
            <div class="glass">
                <p class="muted" style="margin:0;">No live jobs available right now.</p>
            </div>
        @else
            <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;">
                @foreach ($jobs as $job)
                    <article class="glass">
                        <h3 style="margin:0;">{{ $job->title }}</h3>
                        <p class="muted" style="margin:0.25rem 0;">{{ $job->employer->company_name ?? 'Company' }}</p>
                        <p class="muted" style="margin:0;">{{ $job->location ?? 'Location not specified' }}</p>
                        <p class="muted" style="margin:0;">{{ ucfirst($job->employment_type ?? 'full time') }} • {{ ucfirst($job->work_setup ?? 'onsite') }}</p>
                        @if (!empty($job->salary_range))
                            <p class="muted" style="margin:0;">Salary: {{ $job->salary_range }}</p>
                        @endif
                        <p style="font-size:0.95rem;margin-top:0.75rem;">{{ \Illuminate\Support\Str::limit($job->description, 120) }}</p>

                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.75rem;">
                            <a class="chip" href="{{ route('employee.jobs.show', $job->id) }}">Apply on JobBridge</a>

                            <form method="POST" action="{{ route('employee.saved-jobs.store', $job->id) }}">
                                @csrf
                                <button type="submit" class="chip" style="border:none;background:rgba(255,255,255,0.08);cursor:pointer;">
                                    Save job
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if (method_exists($jobs, 'links'))
                <div style="margin-top:1.5rem;">
                    {{ $jobs->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
