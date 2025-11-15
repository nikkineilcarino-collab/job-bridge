<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountType
{
    public function handle(Request $request, Closure $next, string $type): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->needsRoleSelection()) {
            return redirect()->route('account.select');
        }

        if ($type === 'employer' && ! $user->isEmployer()) {
            return redirect()->route($user->isEmployee() ? 'employee.dashboard' : 'home');
        }

        if ($type === 'employee' && ! $user->isEmployee()) {
            return redirect()->route($user->isEmployer() ? 'employer.dashboard' : 'home');
        }

        return $next($request);
    }
}
