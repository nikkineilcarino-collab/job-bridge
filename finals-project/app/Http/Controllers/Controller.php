<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function respond(Request $request, mixed $data, string $message = null, int $status = 200)
    {
        if ($request->expectsJson()) {
            $payload = ['data' => $data];

            if (! is_null($message)) {
                $payload['message'] = $message;
            }

            return response()->json($payload, $status);
        }

        return back()->with('status', $message ?? 'Operation completed.');
    }
}
