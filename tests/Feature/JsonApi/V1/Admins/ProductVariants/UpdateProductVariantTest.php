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

class UpdateProductVariantTest extends TestCase
{
    private string $route;

    private array $attributes;

    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'key',
            'value',
        ];

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $this->route = route(
            'v1.admins.product-variants.update',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_update_product_variants_key(): void
    {
        $attribute = 'key';

        $this->variant->{$attribute} = 'string';

        $data = ['type' => 'product-variants', 'id' => (string) $this->variant->getRouteKey(), 'attributes' => $this->variant->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->variant);

        $this->assertDatabaseHas('product_variants', [
            'id' => $this->variant->id,
            $attribute => $this->variant->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_product_variants_value(): void
    {
        $attribute = 'value';

        $this->variant->{$attribute} = 'string';

        $data = ['type' => 'product-variants', 'id' => (string) $this->variant->getRouteKey(), 'attributes' => $this->variant->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->variant);

        $this->assertDatabaseHas('product_variants', [
            'id' => $this->variant->id,
            $attribute => $this->variant->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_product_variants_product(): void
    {
        $product = Product::factory()->create();

        $related = ['product' => ['data' => ['type' => 'products', 'id' => (string) $product->getRouteKey()]]];

        $data = ['type' => 'product-variants', 'id' => (string) $this->variant->getRouteKey(), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->variant);

        $this->assertDatabaseMissing('product_variants', [
            'id' => $this->variant->id,
            'product_id' => $product->id,
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_product_variants_plus(): void
    {
        $plu = Plu::factory()->create();

        $related = ['plus' => ['data' => [['type' => 'plus', 'id' => (string) $plu->getRouteKey()]]]];

        $data = ['type' => 'product-variants', 'id' => (string) $this->variant->getRouteKey(), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->variant);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_product_variants(): void
    {
        $data = ['type' => 'product-variants', 'id' => (string) $this->variant->getRouteKey(), 'attributes' => $this->variant->only($this->attributes)];

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_product_variants(): void
    {
        $data = ['type' => 'product-variants', 'id' => (string) $this->variant->getRouteKey(), 'attributes' => $this->variant->only($this->attributes)];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
