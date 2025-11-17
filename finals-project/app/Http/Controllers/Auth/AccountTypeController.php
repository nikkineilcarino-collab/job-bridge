<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountTypeController extends Controller
{
    public function show(Request $request)
    {
        if (! $request->user()->needsRoleSelection()) {
            return redirect()->route($request->user()->isEmployer() ? 'employer.dashboard' : 'dashboard');
        }

        return view('auth.choose-role');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_type' => ['required', Rule::in([User::TYPE_EMPLOYER, User::TYPE_EMPLOYEE])],
        ]);

        $user = $request->user();
        $user->update(['user_type' => $request->string('user_type')]);

        if ($user->isEmployer()) {
            $user->ensureEmployerAccount();
            $user->employerProfile()->firstOrCreate();

            return redirect()->route('employer.dashboard')
                ->with('status', 'Welcome! Let’s build your company presence.');
        }

        $user->employeeProfile()->firstOrCreate();

        return redirect()->route('dashboard')
            ->with('status', 'Welcome! Explore gigs tailored for you.');
    }
}
