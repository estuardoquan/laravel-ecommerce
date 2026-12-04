<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Orders;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowShopOrdersTest extends TestCase
{
    private Order $order;

    private Collection $orders;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->forUser()
            ->create();

        $this->route = route('v1.shop.orders.show', $this->order);
    }

    #[Test]
    public function auth_user_can_read_their_own_shop_orders(): void
    {
        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('orders')
            ->get($this->route)
            ->assertFetchedOne($this->order);
    }

    #[Test]
    public function auth_user_can_not_read_another_users_shop_orders(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_read_any_shop_orders(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
