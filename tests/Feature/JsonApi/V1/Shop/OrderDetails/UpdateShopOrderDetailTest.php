<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\OrderDetails;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateShopOrderDetailTest extends TestCase
{
    private OrderDetail $order_detail;

    private User $user;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order_detail = OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->for(Product::factory()->active())
            ->hasPlus()
            ->create();

        $this->user = $this->order_detail->order->user;

        $this->route = route(
            'v1.shop.order-details.update',
            $this->order_detail
        );
    }

    #[Test]
    public function auth_user_can_update_shop_order_details(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $this->order_detail->quantity = 99;

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity'])];

        $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->order_detail);

        $this->assertDatabaseHas('order_details', [
            'id' => $this->order_detail->id,
            'order_id' => $this->order_detail->order->id,
            'product_id' => $this->order_detail->product->id,
            'quantity' => $this->order_detail->quantity,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_shop_order_details_order(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $order = Order::factory()
            ->for($this->user)
            ->create();

        $related = ['order' => ['data' => ['type' => 'orders', 'id' => (string) $order->getRouteKey()]]];

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity']), 'relationships' => $related];

        $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->order_detail);

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail->id,
            'order_id' => $order->id,
            'product_id' => $this->order_detail->product->id,
            'quantity' => $this->order_detail->quantity,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_shop_order_details_product(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $product = Product::factory()
            ->active()
            ->hasPlus()
            ->create();

        $related = ['product' => ['data' => ['type' => 'products', 'id' => (string) $product->getRouteKey()]]];

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity']), 'relationships' => $related];

        $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->order_detail);

        $this->assertDatabaseMissing('order_details', [
            'id' => $this->order_detail->id,
            'order_id' => $this->order_detail->order->id,
            'product_id' => $product->id,
            'quantity' => $this->order_detail->quantity,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_shop_order_details_plus(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $product = Product::factory()
            ->active()
            ->has(
                Plu::factory()
                    ->stock()
            )
            ->create();

        $related = ['plus' => ['data' => $product->plus->map(fn ($related) => ['type' => 'plus', 'id' => (string) $related->getRouteKey()])->all()]];

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity']), 'relationships' => $related];

        $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->order_detail);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $this->order_detail->id,
            'plu_id' => $product->plus->first()->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_another_users_shop_order_details(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->order_detail->quantity = 99;

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity'])];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_update_any_shop_order_details(): void
    {
        $this->order_detail->quantity = 99;

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity'])];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
