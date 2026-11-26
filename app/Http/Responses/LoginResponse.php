<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends admins to the admin panel and customers to their dashboard.
 * The "intended" URL is only ever set by the auth middleware from a request to
 * this application, so it cannot point off-site. A customer whose intended
 * URL is an admin page is still stopped by the admin middleware.
 */
class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false]);
        }

        $default = $request->user()->isAdmin()
            ? route('admin.dashboard')
            : route('dashboard');

        return redirect()->intended($default);
    }
}
