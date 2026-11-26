<?php

namespace App\Support;

/**
 * Guards user-supplied links before they are rendered in href/src attributes.
 * Only absolute http(s) URLs are allowed (blocks javascript:, data:, vbscript:, etc.).
 */
final class SafeUrl
{
    public static function http(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = parse_url($url, PHP_URL_HOST);

        if (! in_array($scheme, ['http', 'https'], true) || ! $host || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        return $url;
    }

    /** Google Maps link for a venue: explicit URL if safe, else built from coordinates. */
    public static function mapLink(?string $url, $lat = null, $lng = null): ?string
    {
        if ($safe = self::http($url)) {
            return $safe;
        }

        if (is_numeric($lat) && is_numeric($lng)) {
            return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($lat.','.$lng);
        }

        return null;
    }

    /** Key-less Google Maps embed URL (coordinates preferred, else address text). */
    public static function mapEmbed($lat = null, $lng = null, ?string $address = null): ?string
    {
        if (is_numeric($lat) && is_numeric($lng)) {
            $query = $lat.','.$lng;
        } elseif ($address) {
            $query = $address;
        } else {
            return null;
        }

        return 'https://maps.google.com/maps?q='.rawurlencode($query).'&z=15&output=embed';
    }
}
