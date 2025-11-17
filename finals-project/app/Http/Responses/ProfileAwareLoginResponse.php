<?php

namespace App\Http\Responses;

use App\Support\DashboardRedirector;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class ProfileAwareLoginResponse implements LoginResponseContract
{
    public function toResponse($request): SymfonyResponse
    {
        $destination = $this->determineDestination($request);

        return $this->respond($request, $destination);
    }

    private function determineDestination(Request $request): string
    {
        $default = DashboardRedirector::for($request->user());

        return $request->session()->pull('url.intended', $default);
    }

    private function respond(Request $request, string $url): SymfonyResponse
    {
        if ($request->header('X-Inertia')) {
            return Inertia::location($url);
        }

        return redirect()->to($url);
    }
}
