<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Variants\Includes;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IncludeShopProductsVariantsIndexTest extends TestCase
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

        $this->route = route('v1.shop.products.index');
    }

    #[Test]
    public function auth_user_can_include_variants_in_shop_products_index(): void
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->IncludePaths('variants')
            ->get($this->route)
            ->assertFetchedMany([$this->product])
            ->assertIsIncluded('product-variants', $this->product->productVariants->first());
    }

    #[Test]
    public function guest_user_can_include_variants_in_shop_products_index(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->IncludePaths('variants')
            ->get($this->route)
            ->assertFetchedMany([$this->product])
            ->assertIsIncluded('product-variants', $this->product->productVariants->first());
    }
}
