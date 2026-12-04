<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Variants;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShopProductsVariantsRelationshipTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->active()
            ->hasProductVariants()
            ->create();

        $this->route = route('v1.shop.products.variants.show', $this->product);
    }

    #[Test]
    public function auth_user_can_index_shop_products_variants_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->get($this->route)
            ->assertFetchedToMany($this->product->productVariants);
    }

    #[Test]
    public function guest_user_can_index_shop_products_variants_relationships(): void
    {
        $this->jsonApi()
            ->expects('product-variants')
            ->get($this->route)
            ->assertFetchedToMany($this->product->productVariants);
    }
}
