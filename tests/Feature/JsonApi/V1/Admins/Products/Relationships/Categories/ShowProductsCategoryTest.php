<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Categories;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Product;
use EQ\LaravelEcommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowProductsCategoryTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->forCategory()
            ->create();

        $this->route = route('v1.admins.products.category.show', $this->product);
    }

    #[Test]
    public function admin_user_can_read_products_category_relationship(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedToOne($this->product->category);
    }

    #[Test]
    public function auth_user_can_not_read_products_category_relationship(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_read_products_category_relationship(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
