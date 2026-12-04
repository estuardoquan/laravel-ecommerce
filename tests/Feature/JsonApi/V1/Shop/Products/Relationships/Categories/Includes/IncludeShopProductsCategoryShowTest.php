<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Categories\Includes;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IncludeShopProductsCategoryShowTest extends TestCase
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

        $this->route = route('v1.shop.products.show', $this->product);
    }

    #[Test]
    public function auth_user_can_include_category_in_shop_products_show(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->IncludePaths('category')
            ->get($this->route)
            ->assertFetchedOne($this->product)
            ->assertIsIncluded('categories', $this->product->category);
    }

    #[Test]
    public function guest_user_can_include_category_in_shop_products_show(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->IncludePaths('category')
            ->get($this->route)
            ->assertFetchedOne($this->product)
            ->assertIsIncluded('categories', $this->product->category);
    }
}
