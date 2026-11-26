<?php

namespace App\Services;

use App\Models\Invitation;
use App\Support\MarathiTransliterator;
use Illuminate\Support\Str;

/**
 * Builds and checks public invitation slugs such as "nandini-weds-mahendra".
 *
 * Rules: lowercase a-z, 0-9 and single hyphens; no leading/trailing hyphen;
 * length within config limits; not a reserved route word; unique across all
 * invitations including soft-deleted ones (old links can never be hijacked).
 */
class SlugService
{
    public const PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    public function suggest(?string $brideName, ?string $groomName, ?int $ignoreId = null): string
    {
        $bride = $this->part($brideName);
        $groom = $this->part($groomName);

        $base = match (true) {
            $bride !== '' && $groom !== '' => "{$bride}-weds-{$groom}",
            $bride !== '' => "{$bride}-wedding",
            $groom !== '' => "{$groom}-wedding",
            default => 'shubh-vivah',
        };

        return $this->unique($base, $ignoreId);
    }

    /** Append -2, -3 … until the slug is free. */
    public function unique(string $base, ?int $ignoreId = null): string
    {
        $max = (int) config('nimantran.invitations.slug_max_length', 80);
        $base = Str::limit($this->normalize($base), $max - 4, '');
        $base = rtrim($base, '-');

        if (strlen($base) < (int) config('nimantran.invitations.slug_min_length', 3)) {
            $base = 'vivah-'.$base;
        }

        $slug = $base;
        $n = 2;
        while (! $this->isAvailable($slug, $ignoreId)) {
            $slug = "{$base}-{$n}";
            $n++;
        }

        return $slug;
    }

    /** Lowercase, transliterate Devanagari, collapse everything else into single hyphens. */
    public function normalize(string $value): string
    {
        $value = MarathiTransliterator::toLatin(trim($value));
        $value = Str::lower(Str::ascii($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';

        return trim($value, '-');
    }

    public function isReserved(string $slug): bool
    {
        return in_array($slug, config('nimantran.invitations.reserved_slugs', []), true);
    }

    public function isWellFormed(string $slug): bool
    {
        $len = strlen($slug);

        return preg_match(self::PATTERN, $slug) === 1
            && $len >= (int) config('nimantran.invitations.slug_min_length', 3)
            && $len <= (int) config('nimantran.invitations.slug_max_length', 80);
    }

    public function isTaken(string $slug, ?int $ignoreId = null): bool
    {
        return Invitation::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists();
    }

    public function isAvailable(string $slug, ?int $ignoreId = null): bool
    {
        return $this->isWellFormed($slug) && ! $this->isReserved($slug) && ! $this->isTaken($slug, $ignoreId);
    }

    private function part(?string $name): string
    {
        if (! $name) {
            return '';
        }

        // First word only: "Nandini Patil" → "nandini".
        $first = preg_split('/\s+/u', trim($name))[0] ?? '';

        return $this->normalize($first);
    }
}
