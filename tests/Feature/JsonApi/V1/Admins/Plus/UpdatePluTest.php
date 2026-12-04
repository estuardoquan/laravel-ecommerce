<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdatePluTest extends TestCase
{
    private string $route;

    private array $attributes;

    private Plu $plu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'price',
            'sku',
        ];

        $this->plu = Plu::factory()
            ->create();

        $this->route = route('v1.admins.plus.update', $this->plu);
    }

    #[Test]
    public function admin_user_can_update_plu_price(): void
    {
        $attribute = 'price';

        $this->plu->{$attribute} = 3.99;

        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->plu);

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_plu_sku(): void
    {
        $attribute = 'sku';

        $this->plu->{$attribute} = 'unique-sku';

        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->plu);

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_plu_slug(): void
    {
        $attribute = 'slug';

        $this->plu->{$attribute} = 'unique-slug';

        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->plu);

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_plu_stock(): void
    {
        $attribute = 'stock';

        $this->plu->{$attribute} = 4;

        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->plu);

        $this->assertDatabaseHas('plus', [
            'id' => $this->plu->id,
            $attribute => $this->plu->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_plu_products(): void
    {
        $product = Product::factory()->create();

        $related = ['products' => ['data' => [['type' => 'products', 'id' => (string) $product->getRouteKey()]]]];

        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->plu);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $product->id,
            'model_type' => Product::class,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_plu_product_variants(): void
    {
        $variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $related = ['product-variants' => ['data' => [['type' => 'product-variants', 'id' => (string) $variant->getRouteKey()]]]];

        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->plu);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $variant->id,
            'model_type' => ProductVariant::class,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_plu_order_details(): void
    {
        $detail = OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->create();

        $related = ['order-details' => ['data' => [['type' => 'order-details', 'id' => (string) $detail->getRouteKey()]]]];

        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->plu);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $detail->id,
            'model_type' => OrderDetail::class,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_plu(): void
    {
        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only($this->attributes)];

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_plu(): void
    {
        $data = ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey(), 'attributes' => $this->plu->only($this->attributes)];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
