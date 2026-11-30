<?php

namespace App\Support;

/**
 * First "letter" of a name for monograms, Devanagari-aware:
 * नंदिनी → नं, क्षमा → क्ष, श्रीकांत → श्री, Anita → A.
 * (mb_substr would cut a conjunct or vowel sign apart and draw a broken glyph.)
 */
final class Initial
{
    private const VIRAMA = "\u{094D}";

    public static function of(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '' || ! preg_match_all('/\X/u', $name, $m)) {
            return '';
        }

        // A cluster ending in a virama (e.g. "क्") joins the next one into a conjunct.
        $initial = '';
        foreach ($m[0] as $cluster) {
            $initial .= $cluster;
            if (! str_ends_with($cluster, self::VIRAMA)) {
                break;
            }
        }

        return $initial;
    }
}
