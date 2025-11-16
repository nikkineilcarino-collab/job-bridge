<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ForceAppUrlForAssets
{
    public function handle(Request $request, Closure $next): Response
    {
        $current = $request->getSchemeAndHttpHost();

        if (! empty($current)) {
            URL::forceRootUrl($current);
        }

        return $next($request);
    }
}
