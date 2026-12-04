<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Product;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowProductVariantProductTest extends TestCase
{
    private ProductVariant $variant;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $this->route = route(
            'v1.admins.product-variants.product.show',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_index_products_variants_product_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToOne($this->variant->product);
    }

    #[Test]
    public function auth_user_can_not_index_products_variants_product_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_products_variants_product_relationships(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
