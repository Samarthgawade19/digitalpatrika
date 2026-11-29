<?php

namespace App\Support;

/**
 * Font stylesheet resolver. Fonts are self-hosted (faster on Indian mobile
 * networks, no third-party request, privacy) once `php artisan fonts:download`
 * has been run; until then the Google Fonts URL is used as a fallback.
 */
final class Fonts
{
    /** Every font query used by the app (templates add theirs via manifests). */
    public const APP_QUERIES = [
        'family=Mukta:wght@400;500;600;700&family=Tiro+Devanagari+Marathi',   // dashboard / marketing
        'family=Tiro+Devanagari+Marathi&family=Mukta:wght@400',               // unavailable page
        'family=Laila:wght@600;700&family=Mukta:wght@400;600',                // printable QR card
    ];

    public static function url(string $query): string
    {
        $local = 'fonts/css/'.self::key($query).'.css';

        return is_file(public_path($local))
            ? asset($local).'?v='.filemtime(public_path($local))
            : 'https://fonts.googleapis.com/css2?'.$query.'&display=swap';
    }

    public static function isLocal(string $query): bool
    {
        return is_file(public_path('fonts/css/'.self::key($query).'.css'));
    }

    public static function key(string $query): string
    {
        return substr(hash('sha256', $query), 0, 16);
    }
}
