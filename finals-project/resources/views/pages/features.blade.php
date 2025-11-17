@extends('layouts.jobbridge')

@section('title', 'JobBridge Features')

@section('content')
    <section class="section">
        <p class="chip">JobBridge</p>
        <h1 style="margin-bottom:1rem;">Features</h1>
        <p class="muted">JobBridge activates curated hiring pipelines, collaborative screening, and growth insights
            bringing employers and Filipino talent together.</p>
    </section>

    <section class="section grid grid-3">
        <article class="glass">
            <h3>Matching Engine</h3>
            <p class="muted">Smart pairing of applicants and roles based on skill proximity and live job data.</p>
        </article>
        <article class="glass">
            <h3>Collaboration</h3>
            <p class="muted">Built-in tasks, reviews, and Livewire powered dispute tracking for streamlined hiring.</p>
        </article>
        <article class="glass">
            <h3>Growth Insights</h3>
            <p class="muted">Role-focused dashboards and skill graphs show where to invest effort next.</p>
        </article>
    </section>
@endsection
