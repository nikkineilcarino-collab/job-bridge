<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class ProfileSetupRegisterResponse implements RegisterResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        if ($user && $user->needsRoleSelection()) {
            return redirect()->route('account.select');
        }

        if ($user && $user->isEmployer()) {
            return redirect()->route('employer.dashboard');
        }

        return redirect()->route('employee.dashboard');
    }
}
