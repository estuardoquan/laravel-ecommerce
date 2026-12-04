<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Orders;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeleteShopOrderTest extends TestCase
{
    private Order $order;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->forUser()
            ->has(
                OrderDetail::factory()
                    ->forProduct()
                    ->hasPlus()
            )->create();

        $this->route = route('v1.shop.orders.destroy', $this->order);
    }

    #[Test]
    public function auth_user_can_delete_his_own_shop_order(): void
    {
        $this->withoutExceptionHandling();

        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('orders', [
            'id' => $this->order->id,
            'user_id' => $this->order->user->id,
        ]);

        $this->assertDatabaseMissing('order_details', [
            'order_id' => $this->order->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_another_users_shop_order(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_delete_any_shop_order(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
