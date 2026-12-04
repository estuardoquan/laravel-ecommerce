<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Categories\Includes;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IncludeShopProductsCategoryIndexTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->active()
            ->forCategory(['active' => 1])
            ->create();

        $this->route = route('v1.shop.products.index');
    }

    #[Test]
    public function auth_user_can_include_category_in_shop_products_index(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->IncludePaths('category')
            ->get($this->route)
            ->assertFetchedMany([$this->product])
            ->assertIsIncluded('categories', $this->product->category);
    }

    #[Test]
    public function guest_user_can_include_category_in_shop_products_index(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->IncludePaths('category')
            ->get($this->route)
            ->assertFetchedMany([$this->product])
            ->assertIsIncluded('categories', $this->product->category);
    }
}
