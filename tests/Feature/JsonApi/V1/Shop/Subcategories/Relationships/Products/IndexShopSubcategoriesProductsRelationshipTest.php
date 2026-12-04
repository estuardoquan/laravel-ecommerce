<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Subcategories\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Subcategory;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopSubcategoriesProductsRelationshipTest extends TestCase
{
    private Subcategory $subcategory;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subcategory = Subcategory::factory()
            ->active()
            ->forCategory()
            ->hasProducts(
                1,
                ['active' => true]
            )->create();

        $this->route = route('v1.shop.subcategories.products.show', $this->subcategory);
    }

    #[Test]
    public function auth_user_can_index_shop_subcategories_products_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->subcategory->products);
    }

    #[Test]
    public function guest_user_can_index_shop_subcategories_products_relationships(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->subcategory->products);
    }
}
