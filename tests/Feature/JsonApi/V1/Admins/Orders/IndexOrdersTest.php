<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Orders;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexOrdersTest extends TestCase
{
    private Order $order;

    private Collection $orders;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order = Order::factory()
            ->for($user = User::factory()
                ->hasAddresses()
                ->create())
            ->hasAttached($user->addresses->first())
            ->create();

        $this->route = route('v1.admins.orders.index');
    }

    #[Test]
    public function admin_user_can_index_orders(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('orders')
            ->get($this->route)
            ->assertFetchedMany([$this->order]);
    }

    #[Test]
    public function auth_user_can_not_index_any_orders(): void
    {
        $user = $this->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_any_orders(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
