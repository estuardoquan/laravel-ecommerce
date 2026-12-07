<?php

namespace EQ\Laravel\Ecommerce\Tests\Unit\Models;

use App\Models\User;
use EQ\Laravel\Ecommerce\Tests\Concerns\CreatesOrders;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class OrderDetailTest extends TestCase
{
    use CreatesOrders;

    #[Test]
    public function units_are_quantity_times_product_multiplier(): void
    {
        $detail = $this->orderFor(User::factory()->create(), [[4, 6, ['1.00']]])->orderDetails->first();

        $this->assertSame(24, $detail->units());
    }

    #[Test]
    public function unit_price_is_the_sum_of_plu_prices(): void
    {
        $detail = $this->orderFor(User::factory()->create(), [[1, 1, ['10.00', '5.50', '0.25']]])->orderDetails->first();

        $this->assertSame(1575, $detail->unitPriceInCents());
    }

    #[Test]
    public function total_is_unit_price_times_units(): void
    {
        $detail = $this->orderFor(User::factory()->create(), [[2, 3, ['10.00', '5.50']]])->orderDetails->first();

        $this->assertSame(9300, $detail->totalInCents());
    }
}
