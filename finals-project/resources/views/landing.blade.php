@extends('layouts.jobbridge')

@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'JobBridge • Philippine Intuitive Hiring Platform')

@section('content')
    <section class="section" id="hero">
        <div class="glass" style="padding:2.5rem; display:grid; gap:2rem;">
            <div style="max-width:760px;">
                <p class="chip">SDG 8 • SDG 4 • SDG 10 aligned</p>
                <h1 style="font-size:3rem; margin-top:0.5rem; margin-bottom:1rem;">
                    Match Filipino talent to dignified work—faster, fairer, smarter.
                </h1>
                <p class="muted" style="font-size:1.1rem;">
                    JobBridge orchestrates proactive matching, instant applications, interview coordination,
                    analytics, and bilingual-ready assistance so applicants, employers, and administrators
                    stay perfectly in-sync.
                </p>
                <div style="margin-top:1.5rem; display:flex; gap:1rem; flex-wrap:wrap;">
                    <a class="primary-btn" href="#jobs">Explore live opportunities</a>
                    <a class="chip" href="#forms">Post a role</a>
                </div>
            </div>
            <div class="grid grid-3" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));">
                @foreach ($stats as $label => $value)
                    <div class="glass" style="padding:1.5rem; background:rgba(255,255,255,0.02);">
                        <p class="muted" style="text-transform:uppercase; font-size:0.75rem; letter-spacing:0.08em;">
                            {{ Str::headline($label) }}
                        </p>
                        <p style="font-size:2rem; font-weight:700;">{{ number_format($value) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="features" class="section">
        <h2>Platform intelligence at work</h2>
        <div class="grid grid-3">
            <article class="glass">
                <h3>Proactive Matching</h3>
                <p class="muted">Ranking engine scans tagged skills, experiences, and learning gaps to surface the best-fit roles for every profile.</p>
            </article>
            <article class="glass">
                <h3>Workflow Visibility</h3>
                <p class="muted">Track status from application to hire, coordinate interviews, and share updates across applicants, employers, and admins.</p>
            </article>
            <article class="glass">
                <h3>Governance & Insights</h3>
                <p class="muted">Analytics, dispute monitoring, and bilingual-ready content help leaders respond quickly and keep hiring equitable.</p>
            </article>
        </div>
    </section>

    <section id="jobs" class="section">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
            <h2>Live opportunities</h2>
            <p class="muted">Engineered on Laravel + MySQL • Data-driven statuses • Soft delete & restore ready</p>
        </div>
        <div class="grid grid-3">
            @foreach ($jobs as $job)
                <article class="glass">
                    <div class="chip">{{ ucfirst($job->employment_type) }} • {{ ucfirst($job->work_setup) }}</div>
                    <h3 style="margin:0.75rem 0 0;">{{ $job->title }}</h3>
                    <p class="muted" style="margin-top:0.35rem;">
                        {{ optional($job->employer)->company_name }} • {{ $job->location }}
                    </p>
                    <p style="margin-top:0.75rem;">{{ Str::limit($job->description, 120) }}</p>
                    <p class="muted" style="font-size:0.85rem;">Key skills:
                        @foreach ($job->skills as $skill)
                            <span class="chip" style="margin-top:0.35rem;">{{ $skill->name }}</span>
                        @endforeach
                    </p>
                    <p class="muted">Status: <strong>{{ ucfirst($job->status) }}</strong></p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section" id="forms">
        <h2>Act instantly</h2>
        <div class="grid grid-3">
            <form class="glass" method="POST" action="{{ route('jobs.store') }}">
                @csrf
                <h3>Post a role</h3>
                <p class="muted">Employers can publish requisitions in seconds.</p>
                <label>Employer
                    <select name="employer_id" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        @foreach ($employers as $employer)
                            <option value="{{ $employer->id }}">{{ $employer->company_name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Title
                    <input type="text" name="title" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                </label>
                <label>Location
                    <input type="text" name="location" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                </label>
                <label>Employment Type
                    <select name="employment_type" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        <option value="full_time">Full time</option>
                        <option value="part_time">Part time</option>
                        <option value="contract">Contract</option>
                    </select>
                </label>
                <label>Work Setup
                    <select name="work_setup" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        <option value="onsite">On-site</option>
                        <option value="hybrid">Hybrid</option>
                        <option value="remote">Remote</option>
                    </select>
                </label>
                <label>Role Highlights
                    <textarea name="description" rows="3" required style="width:100%; padding:0.75rem; margin-top:0.5rem;"></textarea>
                </label>
                <label>Requirements
                    <textarea name="requirements" rows="2" style="width:100%; padding:0.75rem; margin-top:0.5rem;"></textarea>
                </label>
                <label>Salary Range
                    <input type="text" name="salary_range" style="width:100%; padding:0.75rem; margin-top:0.5rem;" placeholder="₱40k - ₱60k">
                </label>
                <label>Tag Skills
                    <select name="skills[]" multiple style="width:100%; padding:0.75rem; margin-top:0.5rem; min-height:110px;">
                        @foreach ($skills as $skill)
                            <option value="{{ $skill->id }}">{{ $skill->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="primary-btn" type="submit">Publish role</button>
            </form>

            <form class="glass" method="POST" action="{{ route('applications.store') }}">
                @csrf
                <h3>Instant apply</h3>
                <p class="muted">Use your saved resume & skill tags.</p>
                <label>Applicant
                    <select name="applicant_id" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        @foreach ($applicants as $applicant)
                            <option value="{{ $applicant->id }}">{{ $applicant->user->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Job
                    <select name="job_id" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        @foreach ($jobs as $job)
                            <option value="{{ $job->id }}">{{ $job->title }} ({{ optional($job->employer)->company_name }})</option>
                        @endforeach
                    </select>
                </label>
                <label>Cover Letter
                    <textarea name="cover_letter" rows="4" style="width:100%; padding:0.75rem; margin-top:0.5rem;"></textarea>
                </label>
                <button class="primary-btn" type="submit">Submit application</button>
            </form>

            <form class="glass" method="POST" action="{{ route('disputes.store') }}">
                @csrf
                <h3>Report concern</h3>
                <p class="muted">Admins receive flagged content instantly.</p>
                <label>Reporter
                    <select id="reporter-select" name="reported_by" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        @foreach ($applicants as $applicant)
                            <option data-role="applicant" value="{{ $applicant->user_id }}">{{ $applicant->user->name }} (Applicant)</option>
                        @endforeach
                        @foreach ($employers as $employer)
                            <option data-role="employer" value="{{ $employer->user_id }}">{{ $employer->user->name }} (Employer)</option>
                        @endforeach
                    </select>
                </label>
                <input type="hidden" name="reporter_role" id="reporter-role" value="applicant">
                <label>Target Type
                    <select name="target_type" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        <option value="App\Models\Job">Job</option>
                        <option value="App\Models\Application">Application</option>
                        <option value="App\Models\Interview">Interview</option>
                    </select>
                </label>
                <label>Target ID
                    <input type="number" name="target_id" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                </label>
                <label>Type
                    <select name="type" required style="width:100%; padding:0.75rem; margin-top:0.5rem;">
                        <option value="job">Job Issue</option>
                        <option value="application">Application</option>
                        <option value="interview">Interview</option>
                        <option value="profile">Profile</option>
                        <option value="other">Other</option>
                    </select>
                </label>
                <label>Details
                    <textarea name="description" rows="4" style="width:100%; padding:0.75rem; margin-top:0.5rem;"></textarea>
                </label>
                <button class="primary-btn" type="submit">File dispute</button>
            </form>
        </div>
    </section>

    <section class="section" id="skills">
        <h2>Skill intelligence</h2>
        <div class="grid grid-3">
            @foreach ($skills as $skill)
                <article class="glass">
                    <div class="chip">{{ $skill->category }}</div>
                    <h3 style="margin:0.8rem 0 0.2rem;">{{ $skill->name }}</h3>
                    <p class="muted">{{ $skill->jobs_count ?? $skill->jobs->count() }} open jobs • {{ $skill->applicants_count ?? $skill->applicants->count() }} tagged applicants</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section">
        <h2>Smart matches & interviews</h2>
        <div class="grid grid-3">
            <div class="glass">
                <h3>Recommended roles</h3>
                <p class="muted">Based on {{ optional($applicants->first())->user->name ?? 'sample applicant' }}</p>
                <ul style="list-style:none; padding:0; margin:0;">
                    @forelse ($matches as $match)
                        <li style="margin-bottom:1rem;">
                            <strong>{{ $match['job']->title }}</strong>
                            <span class="chip">{{ $match['score'] }}% match</span>
                            <p class="muted">{{ optional($match['job']->employer)->company_name }} • {{ $match['job']->location }}</p>
                        </li>
                    @empty
                        <li class="muted">Add applicants to preview matches.</li>
                    @endforelse
                </ul>
            </div>

            <div class="glass">
                <h3>Upcoming interviews</h3>
                <ul style="list-style:none; padding:0; margin:0;">
                    @foreach ($interviews as $interview)
                        <li style="margin-bottom:1rem;">
                            <p><strong>{{ optional($interview->application->applicant->user)->name }}</strong> for {{ optional($interview->application->job)->title }}</p>
                            <p class="muted">{{ $interview->scheduled_time->format('M d, h:i A') }} • {{ ucfirst($interview->mode) }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="glass">
                <h3>Active disputes</h3>
                <ul style="list-style:none; padding:0; margin:0;">
                    @forelse ($disputes as $dispute)
                        <li style="margin-bottom:1rem;">
                            <p><strong>{{ ucfirst($dispute->type) }}</strong> • {{ ucfirst($dispute->status) }}</p>
                            <p class="muted">{{ Str::limit($dispute->description, 80) }}</p>
                        </li>
                    @empty
                        <li class="muted">No open disputes.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>

    <section class="section">
        <h2>Learning journeys</h2>
        <div class="grid grid-3">
            @foreach ($learningTracks as $track)
                <article class="glass">
                    <h3>{{ $track['title'] }}</h3>
                    <p class="muted">Delivered by {{ $track['provider'] }}</p>
                    <div style="margin-top:0.75rem;">
                        @foreach ($track['skills'] as $skill)
                            <span class="chip">{{ $skill }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section">
        <h2>Applicant spotlight</h2>
        <div class="grid grid-3">
            @foreach ($applicants as $applicant)
                <article class="glass">
                    <h3>{{ $applicant->user->name }}</h3>
                    <p class="muted">{{ $applicant->headline }}</p>
                    <p>{{ Str::limit($applicant->bio, 90) }}</p>
                    <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                        @foreach ($applicant->skills->take(3) as $skill)
                            <span class="chip">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reporterSelect = document.getElementById('reporter-select');
            const roleInput = document.getElementById('reporter-role');

            if (reporterSelect && roleInput) {
                const updateRole = () => {
                    const option = reporterSelect.options[reporterSelect.selectedIndex];
                    roleInput.value = option.dataset.role || 'applicant';
                };

                reporterSelect.addEventListener('change', updateRole);
                updateRole();
            }
        });
    </script>
@endpush
