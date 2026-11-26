<?php

namespace App\Support;

/**
 * Minimal Devanagari (Marathi) → Latin transliterator used to suggest URL slugs
 * from Marathi names, e.g. "नंदिनी" → "nandini", "महेंद्र" → "mahendra".
 *
 * It intentionally favours readable, everyday spellings over strict ISO-15919.
 * Non-Devanagari characters are passed through unchanged.
 */
final class MarathiTransliterator
{
    private const VIRAMA = "\u{094D}";

    private const CONSONANTS = [
        'क' => 'k', 'ख' => 'kh', 'ग' => 'g', 'घ' => 'gh', 'ङ' => 'n',
        'च' => 'ch', 'छ' => 'chh', 'ज' => 'j', 'झ' => 'jh', 'ञ' => 'n',
        'ट' => 't', 'ठ' => 'th', 'ड' => 'd', 'ढ' => 'dh', 'ण' => 'n',
        'त' => 't', 'थ' => 'th', 'द' => 'd', 'ध' => 'dh', 'न' => 'n',
        'प' => 'p', 'फ' => 'ph', 'ब' => 'b', 'भ' => 'bh', 'म' => 'm',
        'य' => 'y', 'र' => 'r', 'ल' => 'l', 'व' => 'v', 'ळ' => 'l',
        'श' => 'sh', 'ष' => 'sh', 'स' => 's', 'ह' => 'h',
        'क़' => 'q', 'ख़' => 'kh', 'ग़' => 'g', 'ज़' => 'z', 'फ़' => 'f', 'ड़' => 'd', 'ढ़' => 'dh',
        self::DNYA => 'dny',
    ];

    /** Private-use placeholder for the conjunct "ज्ञ" (Marathi: "dny", as in Dnyaneshwar). */
    private const DNYA = "\u{E000}";

    private const VOWELS = [
        'अ' => 'a', 'आ' => 'aa', 'इ' => 'i', 'ई' => 'i', 'उ' => 'u', 'ऊ' => 'u',
        'ऋ' => 'ru', 'ए' => 'e', 'ऐ' => 'ai', 'ओ' => 'o', 'औ' => 'au', 'ॲ' => 'a', 'ऑ' => 'o',
    ];

    private const MATRAS = [
        'ा' => 'a', 'ि' => 'i', 'ी' => 'i', 'ु' => 'u', 'ू' => 'u', 'ृ' => 'ru',
        'े' => 'e', 'ै' => 'ai', 'ो' => 'o', 'ौ' => 'au', 'ॅ' => 'a', 'ॉ' => 'o',
    ];

    private const SIGNS = ['ं' => 'n', 'ँ' => 'n', 'ः' => 'h', '़' => ''];

    private const DIGITS = ['०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4', '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9'];

    public static function toLatin(string $text): string
    {
        $text = \Normalizer::normalize($text, \Normalizer::FORM_C) ?: $text;
        $text = str_replace('ज'.self::VIRAMA.'ञ', self::DNYA, $text);
        $chars = mb_str_split($text);
        $out = '';
        $count = count($chars);

        for ($i = 0; $i < $count; $i++) {
            $c = $chars[$i];

            if (isset(self::CONSONANTS[$c])) {
                // "व" after a half consonant reads as "w" (स्वाती → swati, ईश्वर → ishwar).
                $out .= ($c === 'व' && ($chars[$i - 1] ?? '') === self::VIRAMA) ? 'w' : self::CONSONANTS[$c];
                $next = $chars[$i + 1] ?? '';

                if ($next === "\u{093C}") { // nukta: skip it
                    $i++;
                    $next = $chars[$i + 1] ?? '';
                }

                if ($next === self::VIRAMA) {
                    $i++; // half consonant: no inherent vowel

                    continue;
                }
                if (isset(self::MATRAS[$next])) {
                    continue; // matra supplies the vowel
                }

                // Inherent "a" — dropped at word end (schwa deletion) unless the
                // consonant closes a conjunct (e.g. "महेंद्र" → mahendra).
                $atWordEnd = $next === '' || ! self::isDevanagariLetter($next) && ! isset(self::SIGNS[$next]);
                $closesConjunct = ($chars[$i - 1] ?? '') === self::VIRAMA;
                if (! $atWordEnd || $closesConjunct) {
                    $out .= 'a';
                }

                continue;
            }

            $out .= self::VOWELS[$c] ?? self::MATRAS[$c] ?? self::SIGNS[$c] ?? self::DIGITS[$c] ?? ($c === self::VIRAMA ? '' : $c);
        }

        return $out;
    }

    private static function isDevanagariLetter(string $c): bool
    {
        return isset(self::CONSONANTS[$c]) || isset(self::VOWELS[$c]) || isset(self::MATRAS[$c]) || $c === self::VIRAMA;
    }
}
