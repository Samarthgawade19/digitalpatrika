<?php

namespace App\Support;

/**
 * Money helpers. All amounts are integers in the smallest unit (paise).
 */
final class Money
{
    public static function format(int $amountInMinorUnits, string $currency = 'INR'): string
    {
        $symbol = $currency === 'INR' ? '₹' : $currency.' ';
        $major = $amountInMinorUnits / 100;

        $decimals = $amountInMinorUnits % 100 === 0 ? 0 : 2;

        return $symbol.number_format($major, $decimals);
    }

    public static function toMinor(float|int|string $major): int
    {
        return (int) round(((float) $major) * 100);
    }
}
