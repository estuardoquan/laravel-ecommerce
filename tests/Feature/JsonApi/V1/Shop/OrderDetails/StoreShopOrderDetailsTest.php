<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\OrderDetails;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StoreShopOrderDetailsTest extends TestCase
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
            ->active()
            ->has(Plu::factory()
                ->stock()
                ->count(5))
            ->has(ProductVariant::factory()
                ->state(new Sequence(
                    ['key' => 'some-key'],
                    ['key' => 'some-other-key']
                ))->count(4))
            ->create();

        $v = $this->product->productVariants;
        $p = $this->product->plus;

        $v[0]->plus()->attach([$p[0], $p[1], $p[3], $p[4]]);
        $v[1]->plus()->attach([$p[0], $p[1], $p[2], $p[3]]);
        $v[2]->plus()->attach([$p[0], $p[2], $p[3], $p[4]]);
        $v[3]->plus()->attach([$p[0], $p[1], $p[2], $p[4]]);

        $plus = $this->product->plus()
            ->whereHasVariantsKeyValue([
                $v[0]->key => $v[0]->value,
                $v[1]->key => $v[1]->value,
            ])->get();

        $this->data = [
            'attributes' => ['quantity'],
            'related' => ['order' => ['data' => ['type' => 'orders', 'id' => (string) $this->order->getRouteKey()]], 'product' => ['data' => ['type' => 'products', 'id' => (string) $this->product->getRouteKey()]], 'plus' => ['data' => $plus
                    ->map(fn ($related) => ['type' => 'plus', 'id' => (string) $related->getRouteKey()])->all()]],
        ];

        $this->route = route('v1.shop.order-details.store');
    }

    #[Test]
    public function auth_user_can_store_shop_order_details_on_product_with_variants(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $v = $this->product->productVariants;
        $plus = $this->product->plus()
            ->whereHasVariantsKeyValue([
                $v[0]->key => $v[0]->value,
                $v[1]->key => $v[1]->value,
            ])->get();

        $response = $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.shop.order-details.index'), ['type' => 'order-details']);

        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertDatabaseHas('order_details', [
            'id' => $id = $response->json('data.id'),
            'product_id' => $this->product->id,
            'order_id' => $this->order->id,
        ]);

        $plus->each(function (Plu $p) use ($id, $order_detail): void {
            $this->assertDatabaseHas('plus', [
                'stock' => $p->stock - $order_detail->quantity,
            ]);

            $this->assertDatabaseHas('model_has_plus', [
                'model_type' => OrderDetail::class,
                'model_id' => $id,
                'plu_id' => $p->id,
            ]);
        });
    }

    #[Test]
    public function auth_user_can_store_shop_order_details_on_product_with_no_variants(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $order_detail = OrderDetail::factory()
            ->make();

        $product = Product::factory()
            ->active()
            ->has(
                Plu::factory()
                    ->stock()
                    ->count(5)
            )->create();

        $data = [
            'attributes' => ['quantity'],
            'related' => ['order' => ['data' => ['type' => 'orders', 'id' => (string) $this->order->getRouteKey()]], 'product' => ['data' => ['type' => 'products', 'id' => (string) $product->getRouteKey()]], 'plus' => ['data' => $product->plus
                    ->map(fn ($related) => ['type' => 'plus', 'id' => (string) $related->getRouteKey()])->all()]],
        ];

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($data['attributes']), 'relationships' => $data['related']];

        $response = $this->jsonApi()
            ->expects('order-details')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.shop.order-details.index'), ['type' => 'order-details']);

        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'user_id' => $this->user->id,
        ]);

        $this->assertDatabaseHas('order_details', [
            'id' => $id = $response->json('data.id'),
            'product_id' => $product->id,
            'order_id' => $this->order->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => OrderDetail::class,
            'model_id' => $id,
            'plu_id' => $product->plus->first()->id,
        ]);
    }

    #[Test]
    public function auth_user_shop_order_details_require_quantity(): void
    {
        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => null
            ]);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_quantity_is_not_string(): void
    {
        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => 'string'
            ]);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_quantity_is_json_api_number(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $data['attributes']['quantity'] = '3';

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_quantity_is_integer(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $data['attributes']['quantity'] = 3.9;

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_quantity_is_positive(): void
    {
        $order_detail = OrderDetail::factory()
            ->make([
                'quantity' => -3
            ]);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_relationship_order_is_required(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['order']);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_relationship_product_is_required(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();
        unset($this->data['related']['product']);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_relationship_plus_is_required(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        unset($this->data['related']['plus']);

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_relationship_plus_with_variants_is_valid(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $v = $this->product->productVariants;

        $plus = $this->product->plus()
            ->whereHasVariantsKeyValue([
                $v[0]->key => $v[0]->value,
                $v[2]->key => $v[2]->value,
            ])->get();

        $this->data['related']['plus'] = ['data' => $plus
            ->map(fn ($related) => ['type' => 'plus', 'id' => (string) $related->getRouteKey()])->all()];

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_shop_order_details_relationship_plus_with_no_variants_is_valid(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $order_detail = OrderDetail::factory()
            ->make();

        $product = Product::factory()
            ->active()
            ->hasPlus(5)
            ->create();

        $data = [
            'attributes' => ['quantity'],
            'related' => ['order' => ['data' => ['type' => 'orders', 'id' => (string) $this->order->getRouteKey()]], 'product' => ['data' => ['type' => 'products', 'id' => (string) $product->getRouteKey()]], 'plus' => ['data' => [['type' => 'plus', 'id' => (string) $product->plus->first()->getRouteKey()]]]],
        ];

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($data['attributes']), 'relationships' => $data['related']];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_can_not_store_another_users_shop_order_details(): void
    {
        $order_detail = OrderDetail::factory()
            ->make();

        $data = ['type' => 'order-details', 'attributes' => $order_detail->only($this->data['attributes']), 'relationships' => $this->data['related']];

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_store_any_shop_order_details(): void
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
