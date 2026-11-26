<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the UI language: logged-in user preference → session → default (Marathi).
 * Business logic is language-agnostic; only translation lookups change.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('nimantran.locales', ['mr', 'en']);

        $locale = $request->user()?->locale
            ?? $request->session()->get('locale')
            ?? config('app.locale');

        if (! in_array($locale, $supported, true)) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
