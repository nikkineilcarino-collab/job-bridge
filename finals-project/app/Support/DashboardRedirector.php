<?php

namespace App\Support;

use App\Models\User;

class DashboardRedirector
{
    public static function for(?User $user): string
    {
        if (! $user) {
            return route('home');
        }

        if ($user->needsRoleSelection()) {
            return route('account.select');
        }

        if ($user->hasRole('admin')) {
            return route('admin.dashboard');
        }

        if ($user->isEmployer()) {
            return route('employer.dashboard');
        }

        if ($user->isEmployee()) {
            return route('dashboard');
        }

        return route('home');
    }
}
