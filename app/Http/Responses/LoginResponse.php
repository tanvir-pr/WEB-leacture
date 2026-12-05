<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

/**
 * Force a full browser redirect after login so Blade pages
 * (dashboard / mainpage) are not opened through Inertia visits.
 */
class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        $home = config('fortify.home', '/dashboard');

        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false], 200);
        }

        return Inertia::location($home);
    }
}
