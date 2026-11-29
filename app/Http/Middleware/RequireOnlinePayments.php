<?php

namespace App\Http\Middleware;

use App\Support\Features;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Checkout, upgrade, customer orders and payment webhooks exist only when online payments are on. */
class RequireOnlinePayments
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(Features::onlinePayments(), 404);

        return $next($request);
    }
}
