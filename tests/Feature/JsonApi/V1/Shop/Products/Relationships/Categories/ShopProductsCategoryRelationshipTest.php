<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShopProductsCategoryRelationshipTest extends TestCase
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

        $this->route = route('v1.shop.products.category.show', $this->product);
    }

    #[Test]
    public function auth_user_can_read_shop_products_category_relationship(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedToOne($this->product->category);
    }

    #[Test]
    public function guest_user_can_read_shop_products_category_relationship(): void
    {
        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedToOne($this->product->category);
    }
}
