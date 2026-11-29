<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Privacy-friendly visitor helpers for analytics.
 * No raw IP addresses are stored: only a hash salted with the app key and
 * the current date (so the same person cannot be tracked across days).
 */
final class Visitor
{
    /** Crawlers and link-preview fetchers (WhatsApp, Facebook, Telegram…) are not counted as views. */
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|telegram|discord|skype|curl|wget|python|headless|lighthouse|pingdom|monitor/i';

    public static function isBot(Request $request): bool
    {
        $agent = (string) $request->userAgent();

        return $agent === '' || preg_match(self::BOT_PATTERN, $agent) === 1;
    }

    public static function hash(Request $request): string
    {
        return hash_hmac('sha256', $request->ip().'|'.$request->userAgent().'|'.now()->toDateString(), (string) config('app.key'));
    }

    public static function device(Request $request): string
    {
        $agent = strtolower((string) $request->userAgent());

        return match (true) {
            str_contains($agent, 'ipad') || str_contains($agent, 'tablet') => 'tablet',
            str_contains($agent, 'mobi') || str_contains($agent, 'android') || str_contains($agent, 'iphone') => 'mobile',
            default => 'desktop',
        };
    }

    public static function referrerHost(Request $request): ?string
    {
        $host = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);

        return $host && $host !== $request->getHost() ? substr($host, 0, 150) : null;
    }
}
