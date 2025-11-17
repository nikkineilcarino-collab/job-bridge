<div>
    <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
        <div>
            <h1>Analytics overview</h1>
            <p class="muted">Visualize growth across users, jobs, and applications.</p>
        </div>
        <select wire:model.live="range"
            style="padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
            <option value="custom">Last 30 days</option>
        </select>
    </div>

    <div class="grid" style="gap:1rem;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
        <article class="glass" style="padding:1rem;">
            <h3>User growth</h3>
            <div wire:ignore>
                <canvas id="userGrowthChart"></canvas>
            </div>
        </article>
        <article class="glass" style="padding:1rem;">
            <h3>Job activity</h3>
            <div wire:ignore>
                <canvas id="jobActivityChart"></canvas>
            </div>
        </article>
        <article class="glass" style="padding:1rem;">
            <h3>Applications</h3>
            <div wire:ignore>
                <canvas id="applicationsChart"></canvas>
            </div>
        </article>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const charts = {
                userGrowthChart: null,
                jobActivityChart: null,
                applicationsChart: null,
            };

            function renderChart(id, labels, data) {
                const ctx = document.getElementById(id);
                if (!ctx) return;

                if (charts[id]) {
                    charts[id].destroy();
                }

                charts[id] = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label: id,
                            data,
                            borderColor: '#3a86ff',
                            backgroundColor: 'rgba(58,134,255,0.2)',
                            tension: 0.3,
                            fill: true,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                        },
                    },
                });
            }

            Livewire.on('analytics-data', ({data}) => {
                if (!data) return;
                renderChart('userGrowthChart', data.userGrowth.labels ?? [], data.userGrowth.values ?? []);
                renderChart('jobActivityChart', data.jobActivity.labels ?? [], data.jobActivity.values ?? []);
                renderChart('applicationsChart', data.applications.labels ?? [], data.applications.values ?? []);
            });
        </script>
    @endpush
</div>
