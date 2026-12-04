<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\OrderDetails;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StoreOrderDetailsTest extends TestCase
{
    private Order $order;

    private Product $product;

    private User $user;

    private array $data;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->order = Order::factory()
            ->for($this->user)
            ->create();

        $this->product = Product::factory()
            ->hasPlus()
            ->create();

        $this->data = [
            'attributes' => ['quantity'],
            'related' => ['order' => ['data' => ['type' => 'orders', 'id' => (string) $this->order->getRouteKey()]], 'product' => ['data' => ['type' => 'products', 'id' => (string) $this->product->getRouteKey()]], 'plus' => ['data' => $this->product->plus->map(fn ($related) => ['type' => 'plus', 'id' => (string) $related->getRouteKey()])->all()]],
        ];

        $this->route = route('v1.admins.order-details.store');
    }

    #[Test]
    public function admin_user_can_store_order_details(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $response = $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.order-details.index'), ['type' => 'order-details']);

        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertDatabaseHas('order_details', [
            'id' => $id = $response->json('data.id'),
            'product_id' => $this->product->id,
            'order_id' => $this->order->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $id,
            'plu_id' => $this->product->plus->first()->id,
        ]);
    }

    #[Test]
    public function admin_user_order_details_require_quantity(): void
    {
        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => null
            ]);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_not_string(): void
    {
        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => 'string'
            ]);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_json_api_number(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $data['attributes']['quantity'] = '3';

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_integer(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $data['attributes']['quantity'] = 3.9;

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function admin_user_order_details_quantity_is_positive(): void
    {
        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => -3
            ]);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function admin_user_order_details_relationship_order_is_required(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['order']);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function admin_user_order_details_relationship_product_is_required(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['product']);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function admin_user_order_details_relationship_plus_is_required(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['plus']);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_can_not_store_any_order_details(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_store_any_order_details(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
