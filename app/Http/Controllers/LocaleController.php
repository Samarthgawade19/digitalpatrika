<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(config('nimantran.locales'))],
        ]);

        $request->session()->put('locale', $validated['locale']);

        if ($user = $request->user()) {
            $user->forceFill(['locale' => $validated['locale']])->save();
        }

        return redirect()->to($this->safeBackPath($request));
    }

    /**
     * Previous page path, but only if it belongs to this application.
     * A foreign or malformed Referer falls back to the home page (no open redirect).
     */
    private function safeBackPath(Request $request): string
    {
        $previous = (string) $request->headers->get('referer', '');
        $parts = parse_url($previous);
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        $host = $parts['host'] ?? null;
        if (! $parts || ! in_array($host, [$request->getHost(), $appHost], true)) {
            return '/';
        }

        // ltrim prevents protocol-relative "//evil.com" paths.
        $path = '/'.ltrim($parts['path'] ?? '/', '/');

        return $path.(isset($parts['query']) ? '?'.$parts['query'] : '');
    }
}
