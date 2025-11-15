@extends('layouts.jobbridge')

@section('title', 'Choose account type')

@section('content')
    <section class="section" style="max-width:900px;margin:0 auto;">
        <div class="glass">
            <h1 style="font-size:2.5rem;margin-bottom:1rem;text-align:center;">How do you want to use JobBridge?</h1>
            <p class="muted" style="text-align:center;margin-bottom:2rem;">
                Pick the option that best describes you. You can complete your profile right after.
            </p>

            <form method="POST" action="{{ route('account.select.store') }}" class="grid gap-6 md:grid-cols-2">
                @csrf
                <button name="user_type" value="employer" type="submit" class="glass"
                    style="border:1px solid rgba(130, 87, 229, 0.4);background:rgba(130,87,229,0.08);cursor:pointer;">
                    <h2 style="font-size:1.5rem;margin-bottom:0.5rem;">I am an Employer</h2>
                    <p class="muted">Post jobs, manage applicants, and hire top Filipino talent.</p>
                </button>

                <button name="user_type" value="employee" type="submit" class="glass"
                    style="border:1px solid rgba(58,134,255,0.4);background:rgba(58,134,255,0.08);cursor:pointer;">
                    <h2 style="font-size:1.5rem;margin-bottom:0.5rem;">I am an Employee/Freelancer</h2>
                    <p class="muted">Search gigs, submit proposals, build your career profile.</p>
                </button>
            </form>
        </div>
    </section>
@endsection
