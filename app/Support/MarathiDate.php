<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Date/time formatting for invitations, e.g. "१० डिसेंबर २०२६" and "सकाळी १०:३०".
 * Month and weekday names come from Carbon's Marathi locale; the time-of-day
 * words come from lang/{locale}/datetime.php (no hardcoded text here).
 */
final class MarathiDate
{
    private const DEVANAGARI_DIGITS = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];

    public static function date(?CarbonInterface $date, bool $devanagariDigits = false, bool $withWeekday = false): ?string
    {
        if (! $date) {
            return null;
        }

        $locale = app()->getLocale();
        $format = $withWeekday ? 'l, j F Y' : 'j F Y';
        $text = $date->copy()->locale($locale)->translatedFormat($format);

        return $devanagariDigits ? self::digits($text) : $text;
    }

    public static function time(?CarbonInterface $time, bool $devanagariDigits = false): ?string
    {
        if (! $time) {
            return null;
        }

        $hour = (int) $time->format('G');
        $period = match (true) {
            $hour >= 4 && $hour < 12 => 'morning',
            $hour >= 12 && $hour < 16 => 'afternoon',
            $hour >= 16 && $hour < 19 => 'evening',
            default => 'night',
        };

        $text = __('datetime.periods.'.$period).' '.$time->format('g:i');

        return $devanagariDigits ? self::digits($text) : $text;
    }

    /** Convert ASCII digits to Devanagari digits. */
    public static function digits(string $text): string
    {
        return strtr($text, array_combine(range(0, 9), self::DEVANAGARI_DIGITS));
    }
}
