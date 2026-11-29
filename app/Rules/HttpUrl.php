<?php

namespace App\Rules;

use App\Support\SafeUrl;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Accepts only absolute http(s) URLs (rejects javascript:, data:, etc.). */
class HttpUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || SafeUrl::http($value) === null) {
            $fail('validation.url')->translate();
        }
    }
}
