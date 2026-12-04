<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\OrderDetails;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateOrderDetailTest extends TestCase
{
    private OrderDetail $order_detail;

    private User $user;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order_detail =  OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->user = $this->order_detail->order->user;

        $this->route = route('v1.admins.order-details.update', $this->order_detail);
    }

    #[Test]
    public function admin_user_can_update_order_details_quantity(): void
    {
        $attribute = 'quantity';

        Passport::actingAs($this->admin, [], 'api');

        $this->order_detail->{$attribute} = 99;

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only([$attribute])];

        $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->order_detail);

        $this->assertDatabaseHas('order_details', [
            'id' => $this->order_detail->id,
            $attribute => $this->order_detail->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_order_details_order(): void
    {
        Passport::actingAs($this->admin, [], 'api');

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
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_order_details_product(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $product = Product::factory()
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
            'product_id' => $product->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_order_details_plus(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $product = Product::factory()
            ->hasPlus()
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
    public function auth_user_can_not_update_any_order_details(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $this->order_detail->quantity = 99;

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity'])];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_any_order_details(): void
    {
        $this->order_detail->quantity = 99;

        $data = ['type' => 'order-details', 'id' => (string) $this->order_detail->getRouteKey(), 'attributes' => $this->order_detail->only(['quantity'])];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
