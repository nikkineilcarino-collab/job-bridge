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
            if ($user->isEmployee()) {
                return redirect()->route('dashboard');
            }

            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        if ($type === 'employee' && ! $user->isEmployee()) {
            if ($user->isEmployer()) {
                return redirect()->route('employer.dashboard');
            }

            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return $next($request);
    }
}
