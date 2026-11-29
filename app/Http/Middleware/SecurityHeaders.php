<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security headers + Content-Security-Policy for every web response.
 *
 * Inline scripts are not allowed except the single static snippet on invitation
 * pages, which is whitelisted by its SHA-256 hash (works with cached HTML;
 * a per-request nonce would not). The dashboard additionally needs
 * 'unsafe-eval' because Alpine.js evaluates its x-* expressions.
 */
class SecurityHeaders
{
    /** Hash of: document.documentElement.classList.add('js') */
    public const INLINE_JS_CLASS_HASH = 'sha256-Du+OJKJSbdUgz5nrHeWWINvez6XKDDU/tyj/5c2uvwo=';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (function_exists('header_remove')) {
            header_remove('X-Powered-By');
        }
        $response->headers->remove('X-Powered-By');

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), usb=(), payment=(self "https://checkout.razorpay.com" "https://api.razorpay.com")',
            'Cross-Origin-Opener-Policy' => 'same-origin-allow-popups',
        ];
        if ($request->isSecure() && app()->isProduction()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }
        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value, false);
        }

        if (config('nimantran.security.csp') && ! $response->headers->has('Content-Security-Policy')) {
            $header = config('nimantran.security.csp_report_only') ? 'Content-Security-Policy-Report-Only' : 'Content-Security-Policy';
            $response->headers->set($header, $this->policy($request));
        }

        return $response;
    }

    private function policy(Request $request): string
    {
        $isPublicInvitation = $request->routeIs('invitations.public.*');
        $media = $this->mediaOrigin();
        $vite = $this->viteDevOrigin();

        $directives = [
            'default-src' => ["'self'"],
            'script-src' => array_filter(["'self'", "'".self::INLINE_JS_CLASS_HASH."'", $isPublicInvitation ? null : "'unsafe-eval'", $isPublicInvitation ? null : 'https://checkout.razorpay.com', $vite]),
            'style-src' => array_filter(["'self'", "'unsafe-inline'", 'https://fonts.googleapis.com', $vite]),
            'font-src' => ["'self'", 'https://fonts.gstatic.com', 'data:'],
            'img-src' => ["'self'", 'data:', 'blob:', 'https:'],
            'media-src' => array_filter(["'self'", 'blob:', $media]),
            'frame-src' => ['https://www.youtube-nocookie.com', 'https://player.vimeo.com', 'https://maps.google.com', 'https://www.google.com', 'https://api.razorpay.com', 'https://checkout.razorpay.com'],
            'connect-src' => array_filter(["'self'", 'https://*.razorpay.com', $vite, $vite ? str_replace(['http://', 'https://'], ['ws://', 'wss://'], $vite) : null]),
            'object-src' => ["'none'"],
            'base-uri' => ["'self'"],
            'form-action' => ["'self'"],
            'frame-ancestors' => ["'none'"],
        ];

        $policy = collect($directives)->map(fn ($sources, $name) => $name.' '.implode(' ', array_unique($sources)))->implode('; ');

        return app()->isProduction() ? $policy.'; upgrade-insecure-requests' : $policy;
    }

    /** Origin of the media disk when it is not this app (e.g. S3 / R2 / CDN). */
    private function mediaOrigin(): ?string
    {
        try {
            $url = Storage::disk(config('nimantran.media_disk'))->url('x');
        } catch (\Throwable) {
            return null;
        }
        $parts = parse_url($url);

        return isset($parts['scheme'], $parts['host']) ? $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '') : null;
    }

    /** Vite dev server origin while `npm run dev` is running (local only). */
    private function viteDevOrigin(): ?string
    {
        $hot = public_path('hot');

        return app()->isLocal() && is_file($hot) ? rtrim(trim((string) file_get_contents($hot)), '/') : null;
    }
}
