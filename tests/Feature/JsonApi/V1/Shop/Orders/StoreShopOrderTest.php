<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Shop\Orders;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Order;
use EQ\LaravelEcommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StoreShopOrderTest extends TestCase
{
    private Order $order;

    private User $user;

    private array $data;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->order = Order::factory()
            ->make();

        $this->data = [
            'attributes' => [],
            'related' => ['user' => ['data' => ['type' => 'users', 'id' => (string) $this->user->getRouteKey()]]],
        ];

        $this->route = route('v1.shop.orders.store');
    }

    #[Test]
    public function auth_user_can_store_shop_order(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $data = ['type' => 'orders', 'attributes' => $this->order->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $response = $this->jsonApi()
            ->expects('orders')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.shop.orders.index'), ['type' => 'orders']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('orders', [
            'id' => $id,
            'user_id' => $this->user->id,
        ]);
    }

    #[Test]
    public function auth_user_shop_order_relationship_user_is_required(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $data = ['type' => 'orders', 'attributes' => $this->order->only($this->data['attributes'])];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_can_not_store_another_users_shop_order(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $data = ['type' => 'orders', 'attributes' => $this->order->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_store_any_shop_order(): void
    {
        $data = ['type' => 'orders', 'attributes' => $this->order->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
