@extends('layouts.jobbridge')

@section('title', 'My JobBridge Workspace')

@section('content')
    <div class="section" style="display:grid;grid-template-columns:240px 1fr;gap:2rem;">
        <aside class="glass" style="height:fit-content;">
            <h3>Employee Menu</h3>
            <ul style="list-style:none;padding-left:0;">
                <li><a href="#">Dashboard overview</a></li>
                <li><a href="#">Browse jobs</a></li>
                <li><a href="#">My applications</a></li>
                <li><a href="#">Saved jobs</a></li>
                <li><a href="#">Messages / Inbox</a></li>
                <li><a href="#">Contracts & engagements</a></li>
                <li><a href="#">Earnings & payouts</a></li>
                <li><a href="#">Profile & resume</a></li>
                <li><a href="#">Account settings</a></li>
            </ul>
        </aside>
        <section class="glass" style="display:flex;flex-direction:column;gap:2rem;">
            <div>
                <h1>Employee dashboard</h1>
                <p class="muted">This is your space to explore jobs, track applications, and manage your career profile.</p>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Quick actions</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    @foreach ([
                        ['label' => 'Browse jobs', 'copy' => 'See curated opportunities.'],
                        ['label' => 'Continue resume setup', 'copy' => 'Finish uploading details.'],
                        ['label' => 'View saved jobs', 'copy' => 'Review favorites.'],
                        ['label' => 'Check application status', 'copy' => 'Stay updated.'],
                    ] as $item)
                        <article class="glass" style="padding:1.25rem;">
                            <h3 style="margin:0 0 0.35rem;">{{ $item['label'] }}</h3>
                            <p class="muted" style="font-size:0.9rem;">{{ $item['copy'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Job suggestions for you</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    @foreach ([
                        ['title' => 'Product Designer', 'company' => 'Nova Labs', 'location' => 'Remote'],
                        ['title' => 'Laravel Developer', 'company' => 'CodeCraft Studio', 'location' => 'Makati, PH'],
                        ['title' => 'Customer Success Lead', 'company' => 'Brightpath', 'location' => 'Hybrid - BGC'],
                    ] as $job)
                        <article class="glass" style="padding:1.25rem;">
                            <h3 style="margin:0;">{{ $job['title'] }}</h3>
                            <p class="muted" style="margin:0.35rem 0;">{{ $job['company'] }} • {{ $job['location'] }}</p>
                            <p style="font-size:0.9rem;">Placeholder description for this suggested job card.</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="section" style="margin:0;padding:0;">
                <h2>Application status overview</h2>
                <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    @foreach ([
                        ['label' => 'Applications submitted', 'value' => 9],
                        ['label' => 'Interviews scheduled', 'value' => 2],
                        ['label' => 'Offers received', 'value' => 1],
                    ] as $card)
                        <article class="glass" style="padding:1.25rem;">
                            <p class="muted" style="text-transform:uppercase;font-size:0.75rem;">{{ $card['label'] }}</p>
                            <p style="font-size:2rem;font-weight:600;margin:0;">{{ $card['value'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="section" style="display:grid;gap:1.5rem;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));margin:0;padding:0;">
                <article class="glass" style="padding:1.25rem;">
                    <h2>Resume & profile completion</h2>
                    <p class="muted">Keep your profile up to date so employers find you faster.</p>
                    <div style="margin:1rem 0;">
                        <div style="height:10px;background:rgba(255,255,255,0.08);border-radius:999px;">
                            <div style="width:64%;height:100%;background:linear-gradient(90deg,#ff8f24,#8257e5);border-radius:999px;"></div>
                        </div>
                        <p style="margin:0.5rem 0 0;font-weight:600;">64% complete</p>
                    </div>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:0.5rem;font-size:0.95rem;">
                        <li>✔ Contact info added</li>
                        <li>✔ Skills tagged</li>
                        <li>◻ Upload portfolio</li>
                        <li>◻ Record intro video</li>
                    </ul>
                </article>

                <article class="glass" style="padding:1.25rem;">
                    <h2>Recent messages</h2>
                    <div style="margin-top:1rem;">
                        @foreach ([
                            ['from' => 'Nova Labs', 'preview' => 'We loved your profile—let’s chat!'],
                            ['from' => 'Brightpath', 'preview' => 'Interview confirmed for Friday 2PM.'],
                            ['from' => 'CodeCraft Studio', 'preview' => 'Can you share availability next week?'],
                        ] as $message)
                            <div style="padding:0.75rem 0;border-bottom:1px solid rgba(148,163,184,0.2);">
                                <p style="margin:0;font-weight:600;">{{ $message['from'] }}</p>
                                <p class="muted" style="margin:0.25rem 0 0;">{{ $message['preview'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </article>
            </div>
        </section>
    </div>
@endsection
