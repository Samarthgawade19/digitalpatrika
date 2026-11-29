<?php

namespace App\Support;

/**
 * Extracts latitude/longitude from common Google Maps link formats, so a
 * customer can simply paste the link they copied from the Maps app.
 *
 *   https://www.google.com/maps/place/X/@20.0193,73.8167,17z
 *   https://www.google.com/maps/place/X/data=!3m1!4b1!4m6!3d20.0193!4d73.8167
 *   https://maps.google.com/?q=20.0193,73.8167
 *   https://www.google.com/maps/search/?api=1&query=20.0193,73.8167
 *
 * Short links (maps.app.goo.gl) do not contain coordinates; they are kept as
 * a plain link and the map embed then uses the address instead.
 */
final class MapCoordinates
{
    private const NUMBER = '(-?\d{1,3}(?:\.\d+)?)';

    /** @return array{0: float, 1: float}|null [lat, lng] */
    public static function fromUrl(?string $url): ?array
    {
        if (! $url || ! SafeUrl::http($url)) {
            return null;
        }

        $url = rawurldecode($url);
        $n = self::NUMBER;
        $patterns = [
            "/!3d{$n}!4d{$n}/",            // exact place pin (most precise)
            "/@{$n},{$n}/",                // map viewport centre
            "/[?&](?:q|query|ll|destination)={$n},\s*{$n}/",
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $m)) {
                [$lat, $lng] = [(float) $m[1], (float) $m[2]];
                if (abs($lat) <= 90 && abs($lng) <= 180) {
                    return [round($lat, 7), round($lng, 7)];
                }
            }
        }

        return null;
    }
}
