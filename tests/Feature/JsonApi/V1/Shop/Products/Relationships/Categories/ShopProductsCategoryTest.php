<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShopProductsCategoryTest extends TestCase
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

        $this->route = route('v1.shop.products.category', $this->product);
    }

    #[Test]
    public function auth_user_can_read_products_category(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedOne($this->product->category);
    }

    #[Test]
    public function guest_user_can_read_products_category(): void
    {
        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedOne($this->product->category);
    }
}
