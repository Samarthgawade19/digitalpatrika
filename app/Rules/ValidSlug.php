<?php

namespace App\Rules;

use App\Services\SlugService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validates a customer-chosen invitation slug: format, reserved words and
 * uniqueness (including soft-deleted invitations).
 */
class ValidSlug implements ValidationRule
{
    public function __construct(private ?int $ignoreInvitationId = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $slugs = app(SlugService::class);
        $value = (string) $value;

        if (! $slugs->isWellFormed($value)) {
            $fail('builder.slug.invalid')->translate([
                'min' => config('nimantran.invitations.slug_min_length'),
                'max' => config('nimantran.invitations.slug_max_length'),
            ]);

            return;
        }

        if ($slugs->isReserved($value)) {
            $fail('builder.slug.reserved')->translate();

            return;
        }

        if ($slugs->isTaken($value, $this->ignoreInvitationId)) {
            $fail('builder.slug.taken')->translate();
        }
    }
}
