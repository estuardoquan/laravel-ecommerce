<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StorePluTest extends TestCase
{
    private string $route;

    private array $attributes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'price',
            'sku',
        ];

        $this->route = route('v1.admins.plus.store');
    }

    #[Test]
    public function admin_user_can_store_plu_min(): void
    {
        $plu = Plu::factory()
            ->make();

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.plus.index'), ['type' => 'plus']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('plus', [
            'id' => $id,
            'slug' => null,
            'stock' => 0,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_slug_attribute(): void
    {
        $attribute = 'slug';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = 'unique-slug',
            ]);

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.plus.index'), ['type' => 'plus']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('plus', [
            'id' => $id,
            $attribute => $value,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_stock_attribute(): void
    {
        $attribute = 'stock';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = 10,
            ]);

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.plus.index'), ['type' => 'plus']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('plus', [
            'id' => $id,
            $attribute => $value,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_products_relationship(): void
    {
        $plu = Plu::factory()
            ->make();

        $product = Product::factory()->create();

        $related = ['products' => ['data' => [['type' => 'products', 'id' => (string) $product->getRouteKey()]]]];

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.plus.index'), ['type' => 'plus']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $product->id,
            'plu_id' => $id,
        ]);
    }

    #[Test]
    public function admin_user_can_store_plu_with_variants_relationship(): void
    {
        $plu = Plu::factory()
            ->make();

        $variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $related = ['product-variants' => ['data' => [['type' => 'product-variants', 'id' => (string) $variant->getRouteKey()]]]];

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('plus')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.plus.index'), ['type' => 'plus']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $variant->id,
            'plu_id' => $id,
        ]);
    }

    #[Test]
    public function plu_price_is_json_api_number(): void
    {
        $attribute = 'price';

        $plu = Plu::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        $data['attributes'][$attribute] = '3.99';

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_price_is_float_2_decimal(): void
    {
        $attribute = 'price';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = 3.999,
            ]);

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_price_is_positive(): void
    {
        $attribute = 'price';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = -3,
            ]);

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_stock_is_json_api_number(): void
    {
        $attribute = 'stock';

        $plu = Plu::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        $data['attributes'][$attribute] = '3';

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_stock_is_integer(): void
    {
        $attribute = 'stock';

        $plu = Plu::factory()
            ->make();

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        $data['attributes'][$attribute] = 3.99;

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_stock_is_positive(): void
    {
        $attribute = 'stock';

        $plu = Plu::factory()
            ->make([
                $attribute => $value = -3,
            ]);

        array_push($this->attributes, $attribute);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_slug_is_unique(): void
    {
        Plu::factory()->create([
            'slug' => 'unique-slug',
        ]);

        $plu = Plu::factory()
            ->make([
                'slug' => 'unique-slug',
            ]);

        array_push($this->attributes, 'slug');

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_sku_is_required(): void
    {
        $plu = Plu::factory()
            ->make([
                'sku' => null
            ]);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function plu_sku_is_unique(): void
    {
        Plu::factory()->create([
            'sku' => 'unique-sku',
        ]);

        $plu = Plu::factory()
            ->make([
                'sku' => 'unique-sku',
            ]);

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_can_not_store_plu(): void
    {
        $plu = Plu::factory()
            ->make();

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_store_plu(): void
    {
        $plu = Plu::factory()
            ->make();

        $data = ['type' => 'plus', 'attributes' => $plu->only($this->attributes)];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
