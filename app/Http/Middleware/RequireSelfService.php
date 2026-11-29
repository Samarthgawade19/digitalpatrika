<?php

namespace App\Http\Middleware;

use App\Support\Features;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Managed-service mode: only admins may use the logged-in area. A customer
 * session (e.g. from before the switch) is ended and sent to the website.
 */
class RequireSelfService
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isAdmin() && ! Features::selfService()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')->with('error', __('order.login_closed'));
        }

        return $next($request);
    }
}
