<?php

namespace EQ\Laravel\Ecommerce\Tests\Unit\Models;

use App\Models\User;
use EQ\Laravel\Ecommerce\Enums\OrderStatus;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Tests\Concerns\CreatesOrders;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use PHPUnit\Framework\Attributes\Test;

class OrderTest extends TestCase
{
    use CreatesOrders;

    #[Test]
    public function new_orders_are_pending(): void
    {
        $this->assertSame(OrderStatus::Pending, (new Order)->status);

        $order = Order::factory()->for(User::factory()->create())->create();

        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertFalse($order->isPaid());
    }

    #[Test]
    public function paid_orders_cast_status_and_paid_at(): void
    {
        $order = $this->orderFor(User::factory()->create(), [], ['status' => 'paid', 'paid_at' => now()])->fresh();

        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertTrue($order->isPaid());
        $this->assertInstanceOf(\DateTimeInterface::class, $order->paid_at);
    }

    #[Test]
    public function total_is_quantity_times_multiplier_times_plu_prices(): void
    {
        $order = $this->orderFor(User::factory()->create(), [
            [2, 3, ['10.00', '5.50']], // 15.50 * 6 = 93.00
            [1, 1, ['19.99']],         // 19.99
        ]);

        $this->assertSame(11299, $order->totalInCents());
        $this->assertSame('112.99', $order->total());
    }

    #[Test]
    public function total_avoids_float_rounding(): void
    {
        $order = $this->orderFor(User::factory()->create(), [[3, 1, ['0.10', '0.20']]]);

        $this->assertSame(90, $order->totalInCents());
        $this->assertSame('0.90', $order->total());
    }

    #[Test]
    public function order_without_details_totals_zero(): void
    {
        $order = $this->orderFor(User::factory()->create(), []);

        $this->assertSame(0, $order->totalInCents());
        $this->assertSame('0.00', $order->total());
    }

    #[Test]
    public function addresses_are_attached_through_model_has_addresses(): void
    {
        $user = User::factory()->create();
        $order = $this->orderFor($user, []);
        $address = $this->addressFor($user);

        $this->assertInstanceOf(BelongsToMany::class, $order->addresses());

        $order->addresses()->attach($address);

        $this->assertTrue($order->addresses()->first()->is($address));
        $this->assertDatabaseHas('model_has_addresses', [
            'address_id' => $address->getKey(),
            'model_id' => $order->getKey(),
            'model_type' => $order->getMorphClass(),
        ]);
    }

    #[Test]
    public function serialized_dates_are_not_relative(): void
    {
        $order = Order::factory()->for(User::factory()->create())->create();

        $this->assertStringNotContainsString('ago', $order->toArray()['created_at']);
    }
}
