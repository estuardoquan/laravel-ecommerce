<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Orders;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeleteOrderTest extends TestCase
{
    private Order $order;

    private OrderDetail $order_detail;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->forUser()
            ->create();

        $this->order_detail = OrderDetail::factory()
            ->for($this->order)
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->route = route('v1.admins.orders.destroy', $this->order);
    }

    #[Test]
    public function admin_user_can_delete_any_shop_order(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('orders', [
            'id' => $this->order->id,
            'user_id' => $this->order->user->id,
        ]);

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail,
            'order_id' => $this->order->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $this->order_detail->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_shop_order(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_delete_any_shop_order(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
