<?php

namespace EQ\Laravel\Ecommerce\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Slug implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (str_contains($value, '--')) {
            $fail('The :attribute must not contain double hyphens.');
        }

        if (preg_match('/^[\-]/', $value)) {
            $fail('The :attribute must not begin with hyphens.');
        }

        if (preg_match('/[\-]$/', $value)) {
            $fail('The :attribute must not end with hyphens.');
        }

        if (!preg_match('/^[a-z0-9\-]+$/', $value)) {
            $fail('The :attribute must be a valid slug (lowercase letters, numbers, and single hyphens only).');
        }
    }
}
