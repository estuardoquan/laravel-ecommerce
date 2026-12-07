<?php

namespace EQ\Laravel\Ecommerce\Tests\Concerns;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Address;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;

trait CreatesOrders
{
    /**
     * Order owned by $user. Each line is [quantity, product multiplier, [PLU prices]].
     *
     * @param  array<int, array{0: int, 1: int, 2: array<int, string>}>  $lines
     */
    protected function orderFor(User $user, array $lines = [[1, 1, ['10.00']]], array $attributes = []): Order
    {
        $order = Order::factory()->for($user)->create($attributes);

        foreach ($lines as [$quantity, $multiplier, $prices]) {
            $product = Product::factory()->create(['multiplier' => $multiplier]);

            $detail = OrderDetail::factory()
                ->for($order)
                ->for($product)
                ->create(['quantity' => $quantity]);

            foreach ($prices as $price) {
                $detail->plus()->attach(Plu::factory()->create(['price' => $price]));
            }
        }

        return $order;
    }

    protected function addressFor(User $user, array $attributes = []): Address
    {
        return Address::factory()->for($user, 'addressable')->create($attributes);
    }
}
