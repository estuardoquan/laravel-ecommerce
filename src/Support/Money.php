<?php

namespace EQ\Laravel\Ecommerce\Support;

class Money
{
    /**
     * Convert a decimal amount to integer cents.
     */
    public static function toCents(float|int|string|null $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }

    /**
     * Format integer cents as a decimal string with two places, e.g. "1234.50".
     */
    public static function format(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
