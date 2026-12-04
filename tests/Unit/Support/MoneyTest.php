<?php

namespace EQ\Laravel\Ecommerce\Tests\Unit\Support;

use EQ\Laravel\Ecommerce\Support\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public static function amounts(): array
    {
        return [
            'float with binary rounding error' => [19.99, 1999],
            'sum of floats' => [0.1 + 0.2, 30],
            'decimal string' => ['1234.50', 123450],
            'integer' => [7, 700],
            'null' => [null, 0],
        ];
    }

    #[Test]
    #[DataProvider('amounts')]
    public function converts_amounts_to_integer_cents(float|int|string|null $amount, int $cents): void
    {
        $this->assertSame($cents, Money::toCents($amount));
    }

    #[Test]
    public function formats_cents_with_two_decimal_places(): void
    {
        $this->assertSame('1234.50', Money::format(123450));
        $this->assertSame('0.05', Money::format(5));
        $this->assertSame('0.00', Money::format(0));
    }

    #[Test]
    public function format_uses_no_thousands_separator(): void
    {
        $this->assertSame('1234567.89', Money::format(123456789));
    }
}
