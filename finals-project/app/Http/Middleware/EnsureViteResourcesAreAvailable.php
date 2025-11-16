<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureViteResourcesAreAvailable
{
    public function handle(Request $request, Closure $next): Response
    {
        $hotPath = public_path('hot');

        if (app()->environment('local') && is_file($hotPath)) {
            if (! $this->devServerReachable($hotPath)) {
                @unlink($hotPath);
            }
        }

        return $next($request);
    }

    private function devServerReachable(string $hotFile): bool
    {
        $url = trim(@file_get_contents($hotFile));

        if ($url === '') {
            return false;
        }

        $parts = parse_url($url);

        if ($parts === false) {
            return false;
        }

        $host = $parts['host'] ?? '127.0.0.1';
        $port = $parts['port'] ?? 80;

        if (isset($parts['host']) && str_starts_with($parts['host'], '[')) {
            $host = trim($parts['host'], '[]');
        }

        $timeout = 0.25;
        $connection = @fsockopen($host, $port, $errno, $errstr, $timeout);

        if (is_resource($connection)) {
            fclose($connection);

            return true;
        }

        return false;
    }
}
