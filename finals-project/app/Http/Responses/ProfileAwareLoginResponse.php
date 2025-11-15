<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class ProfileAwareLoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        if ($user && $user->needsRoleSelection()) {
            return redirect()->route('account.select');
        }

        if ($user && $user->requiresProfileSetup() && ! $user->hasCompletedProfile()) {
            return redirect()->route('profile.setup');
        }

        if ($user && $user->isEmployer()) {
            return redirect()->intended(route('employer.dashboard'));
        }

        if ($user && $user->isEmployee()) {
            return redirect()->intended(route('employee.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }
}
