<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Authentication required.'], 401);
            }

            return redirect('/login');
        }

        if ($roles && ! $user->hasRole($roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You are not allowed to access this resource.'], 403);
            }

            abort(403);
        }

        return $next($request);
    }
}
