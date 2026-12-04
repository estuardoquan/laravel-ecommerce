<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowCategoriesProductsTest extends TestCase
{
    private Category $category;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()
            ->hasProducts(2)
            ->create();

        $this->route = route('v1.admins.categories.products.show', $this->category);
    }

    #[Test]
    public function admin_user_can_show_categories_products_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->category->products);
    }

    #[Test]
    public function auth_user_can_not_index_categories_products_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_categories_products_relationships(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
