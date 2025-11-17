@extends('layouts.jobbridge')

@section('title', 'JobBridge Skill Graph')

@section('content')
    <section class="section">
        <p class="chip">Insights</p>
        <h1 style="margin-bottom:1rem;">Skill Graph</h1>
        <p class="muted">Imagine a visual overview of in-demand skills and talent supply. This placeholder verifies the
            navigation and routing pipeline.</p>
    </section>

    <section class="section grid grid-3">
        @php
            $skills = [
                ['name' => 'Laravel', 'momentum' => 92, 'jobs' => 12, 'candidates' => 28],
                ['name' => 'React', 'momentum' => 88, 'jobs' => 10, 'candidates' => 24],
                ['name' => 'Product Strategy', 'momentum' => 81, 'jobs' => 7, 'candidates' => 18],
            ];
        @endphp

        @foreach ($skills as $skill)
            <article class="glass">
                <h3>{{ $skill['name'] }}</h3>
                <p class="muted">Trending momentum score: {{ $skill['momentum'] }}%</p>
                <div style="margin-top:1rem;">
                    <span class="chip">Jobs: {{ $skill['jobs'] }}</span>
                    <span class="chip">Active candidates: {{ $skill['candidates'] }}</span>
                </div>
            </article>
        @endforeach
    </section>
@endsection
