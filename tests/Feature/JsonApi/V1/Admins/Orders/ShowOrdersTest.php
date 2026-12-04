<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Orders;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowOrdersTest extends TestCase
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

        $this->route = route('v1.admins.orders.show', $this->order);
    }

    #[Test]
    public function admin_user_can_read_any_order(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('orders')
            ->get($this->route)
            ->assertFetchedOne($this->order);
    }

    #[Test]
    public function auth_user_can_not_read_any_order(): void
    {
        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_read_any_order(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
