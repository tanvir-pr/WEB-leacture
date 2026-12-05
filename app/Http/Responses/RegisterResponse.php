<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Symfony\Component\HttpFoundation\Response;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request): Response
    {
        $home = config('fortify.home', '/dashboard');

        if ($request->wantsJson()) {
            return new JsonResponse(['redirect' => $home], 201);
        }

        return Inertia::location($home);
    }
}
