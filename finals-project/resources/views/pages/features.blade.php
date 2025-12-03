@extends('layouts.jobbridge')

@section('title', 'JobBridge Features')

@section('content')
    <section class="section">
        <div style="display:flex;flex-direction:column;gap:0.75rem;">
            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.75rem;">
                <div>
                    <h1 style="margin:0 0 0.35rem 0;">Features</h1>
                    <p class="muted" style="margin:0;">Hiring pipelines, collaborative screening, and growth insights for Filipino talent.</p>
                </div>
                <div id="feature-filters" style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    @foreach (['all' => 'All', 'matching' => 'Matching', 'collaboration' => 'Collaboration', 'insights' => 'Insights'] as $key => $label)
                        <button class="chip feature-filter" data-filter="{{ $key }}" style="cursor:pointer;border:none;background:rgba(255,255,255,0.08);">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section grid grid-3" id="feature-grid">
        <article class="glass feature-card" data-category="matching">
            <header style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                <div>
                    <h3 style="margin:0;">Matching Engine</h3>
                    <p class="muted" style="margin:0.2rem 0 0;">Skill proximity, history, and recency aware.</p>
                </div>
                <button class="chip feature-toggle" aria-expanded="false" style="cursor:pointer;border:none;">Details</button>
            </header>
            <div class="muted feature-body" style="margin-top:0.75rem;display:none;">
                <ul style="margin:0;padding-left:1rem;display:grid;gap:0.35rem;">
                    <li>Ranks candidates by skills, recency, and hiring signals.</li>
                    <li>Auto-suggests top 5 per role and highlights skill gaps.</li>
                    <li>One-click shortlist to move to interview.</li>
                </ul>
            </div>
        </article>

        <article class="glass feature-card" data-category="collaboration">
            <header style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                <div>
                    <h3 style="margin:0;">Collaboration</h3>
                    <p class="muted" style="margin:0.2rem 0 0;">Reviews, tasks, and Livewire messaging.</p>
                </div>
                <button class="chip feature-toggle" aria-expanded="false" style="cursor:pointer;border:none;">Details</button>
            </header>
            <div class="muted feature-body" style="margin-top:0.75rem;display:none;">
                <ul style="margin:0;padding-left:1rem;display:grid;gap:0.35rem;">
                    <li>Shared inbox with role-based access for hiring teams.</li>
                    <li>Inline notes and verdicts on each candidate.</li>
                    <li>Dispute tracking with status and resolution notes.</li>
                </ul>
            </div>
        </article>

        <article class="glass feature-card" data-category="insights">
            <header style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                <div>
                    <h3 style="margin:0;">Growth Insights</h3>
                    <p class="muted" style="margin:0.2rem 0 0;">Role dashboards and skill graphs.</p>
                </div>
                <button class="chip feature-toggle" aria-expanded="false" style="cursor:pointer;border:none;">Details</button>
            </header>
            <div class="muted feature-body" style="margin-top:0.75rem;display:none;">
                <ul style="margin:0;padding-left:1rem;display:grid;gap:0.35rem;">
                    <li>Open roles, applicants, and time-to-hire in one view.</li>
                    <li>Skill heatmaps to spot gaps and training needs.</li>
                    <li>Exportable snapshots for leadership updates.</li>
                </ul>
            </div>
        </article>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const filters = document.querySelectorAll('.feature-filter');
                const cards = document.querySelectorAll('.feature-card');
                const toggles = document.querySelectorAll('.feature-toggle');

                filters.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const target = btn.dataset.filter;
                        filters.forEach((b) => b.classList.remove('active'));
                        btn.classList.add('active');

                        cards.forEach((card) => {
                            const category = card.dataset.category;
                            const show = target === 'all' || category === target;
                            card.style.display = show ? 'block' : 'none';
                        });
                    });
                });

                toggles.forEach((toggle) => {
                    toggle.addEventListener('click', () => {
                        const expanded = toggle.getAttribute('aria-expanded') === 'true';
                        toggle.setAttribute('aria-expanded', (!expanded).toString());
                        const body = toggle.closest('.feature-card')?.querySelector('.feature-body');
                        if (body) {
                            body.style.display = expanded ? 'none' : 'block';
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
