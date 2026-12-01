<?php

namespace EQ\LaravelEcommerce\Rules;

use Illuminate\Contracts\Validation\ValidationRule;

class Rule
{
    static function slug(): ValidationRule
    {
        return new Slug();
    }
}
