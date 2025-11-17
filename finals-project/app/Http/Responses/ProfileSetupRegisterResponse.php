<?php

namespace App\Http\Responses;

use App\Support\DashboardRedirector;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Symfony\Component\HttpFoundation\Response;

class ProfileSetupRegisterResponse implements RegisterResponseContract
{
    public function toResponse($request): Response
    {
        $destination = DashboardRedirector::for($request->user());

        if ($request->header('X-Inertia')) {
            return Inertia::location($destination);
        }

        return redirect()->to($destination);
    }
}
