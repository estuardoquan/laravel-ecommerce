<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Shop\Categories\Relationships\Products;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Category;
use EQ\LaravelEcommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopCategoriesProductsRelationshipTest extends TestCase
{
    private Category $category;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()
            ->active()
            ->hasProducts(
                1,
                ['active' => true]
            )->create();

        $this->route = route('v1.shop.categories.products.show', $this->category);
    }

    #[Test]
    public function auth_user_can_index_shop_categories_products_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->category->products);
    }

    #[Test]
    public function guest_user_can_index_shop_categories_products_relationships(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->category->products);
    }
}
