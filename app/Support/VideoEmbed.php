<?php

namespace App\Support;

/**
 * Parses YouTube / Vimeo links into a provider + id, and builds safe embed URLs.
 * Only the parsed id is stored; arbitrary URLs/HTML are never embedded.
 */
final class VideoEmbed
{
    private const YOUTUBE_ID = '/^[A-Za-z0-9_-]{11}$/';

    private const VIMEO_ID = '/^\d{6,12}$/';

    /** @return array{provider:string,id:string}|null */
    public static function parse(?string $url): ?array
    {
        $url = SafeUrl::http($url);
        if (! $url) {
            return null;
        }

        $host = strtolower(preg_replace('/^(www\.|m\.)/', '', (string) parse_url($url, PHP_URL_HOST)));
        $path = (string) parse_url($url, PHP_URL_PATH);
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        $id = match (true) {
            $host === 'youtu.be' => ltrim($path, '/'),
            in_array($host, ['youtube.com', 'youtube-nocookie.com'], true) && $path === '/watch' => $query['v'] ?? null,
            in_array($host, ['youtube.com', 'youtube-nocookie.com'], true) && preg_match('#^/(embed|shorts|live)/([^/]+)#', $path, $m) === 1 => $m[2],
            default => null,
        };
        if (is_string($id) && preg_match(self::YOUTUBE_ID, $id)) {
            return ['provider' => 'youtube', 'id' => $id];
        }

        if (in_array($host, ['vimeo.com', 'player.vimeo.com'], true) && preg_match('#/(?:video/)?(\d{6,12})(?:$|/|\?)#', $path.'/', $m)) {
            return ['provider' => 'vimeo', 'id' => $m[1]];
        }

        return null;
    }

    public static function embedUrl(?string $provider, ?string $id): ?string
    {
        return match (true) {
            $provider === 'youtube' && is_string($id) && preg_match(self::YOUTUBE_ID, $id) === 1 => "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1&playsinline=1",
            $provider === 'vimeo' && is_string($id) && preg_match(self::VIMEO_ID, $id) === 1 => "https://player.vimeo.com/video/{$id}?dnt=1",
            default => null,
        };
    }
}
