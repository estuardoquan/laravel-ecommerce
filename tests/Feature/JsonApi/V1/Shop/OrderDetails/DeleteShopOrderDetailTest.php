<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\OrderDetails;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeleteShopOrderDetailTest extends TestCase
{
    private OrderDetail $order_detail;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order_detail = OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->route = route(
            'v1.shop.order-details.destroy',
            $this->order_detail
        );
    }

    #[Test]
    public function auth_user_can_delete_his_own_shop_order_details(): void
    {
        $user = $this->order_detail->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $this->order_detail->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_another_users_shop_order_details(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_delete_any_shop_order_details(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
