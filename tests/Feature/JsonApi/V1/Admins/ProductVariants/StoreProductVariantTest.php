<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\ProductVariants;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StoreProductVariantTest extends TestCase
{
    private Product $product;

    private string $route;

    private array $attributes;

    private array $related;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->create();

        $this->related = [
            'product' => ['data' => ['type' => 'products', 'id' => (string) $this->product->getRouteKey()]]
        ];

        $this->attributes = [
            'key',
            'value',
        ];

        $this->route = route('v1.admins.product-variants.store');
    }

    #[Test]
    public function admin_user_can_store_product_variants_min(): void
    {
        $variant = ProductVariant::factory()
            ->make();

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $this->related];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('product-variants')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.product-variants.index'), ['type' => 'product-variants']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('product_variants', [
            'id' => $id,
            'product_id' => $this->product->id,
        ]);
    }

    #[Test]
    public function admin_user_can_store_product_variants_with_plu(): void
    {
        $plu = Plu::factory()->create();

        $variant = ProductVariant::factory()
            ->make();

        $related = array_merge($this->related, [
            'plus' => ['data' => [['type' => 'plus', 'id' => (string) $plu->getRouteKey()]]],
        ]);

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('product-variants')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.product-variants.index'), ['type' => 'product-variants']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('product_variants', [
            'id' => $id,
            'product_id' => $this->product->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $id,
            'plu_id' => $plu->id,
        ]);
    }

    #[Test]
    public function product_variants_key_is_required(): void
    {
        $attribute = 'key';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = null,
            ]);

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $this->related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function product_variants_key_is_string(): void
    {
        $attribute = 'key';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = 2,
            ]);

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $this->related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function product_variants_value_is_required(): void
    {
        $attribute = 'value';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = null,
            ]);

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $this->related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function product_variants_value_is_string(): void
    {
        $attribute = 'value';

        $variant = ProductVariant::factory()
            ->make([
                $attribute => $value = 2,
            ]);

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $this->related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function product_variants_relationship_product_is_required(): void
    {
        $variant = ProductVariant::factory()
            ->make();

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function product_variants_relationship_product_is_to_one(): void
    {
        $related = ['product' => ['data' => [['type' => 'products', 'id' => (string) $this->product->getRouteKey()]]]];

        $variant = ProductVariant::factory()
            ->make();

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '400']);
    }

    #[Test]
    public function product_variants_relationship_plus_is_to_many(): void
    {
        $plu = Plu::factory()->create();

        $this->product->plus()->attach($plu);

        $related = array_merge($this->related, [
            'plus' => ['data' => ['type' => 'plus', 'id' => (string) $plu->getRouteKey()]],
        ]);

        $variant = ProductVariant::factory()
            ->make();

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '400']);
    }

    #[Test]
    public function auth_user_can_not_store_product_variants(): void
    {
        $variant = ProductVariant::factory()
            ->make();

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $this->related];

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_store_product_variants(): void
    {
        $variant = ProductVariant::factory()
            ->make();

        $data = ['type' => 'product-variants', 'attributes' => $variant->only($this->attributes), 'relationships' => $this->related];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
