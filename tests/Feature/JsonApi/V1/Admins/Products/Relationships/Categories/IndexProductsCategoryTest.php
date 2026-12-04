<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexProductsCategoryTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->forCategory()
            ->create();

        $this->route = route('v1.admins.products.category', $this->product);
    }

    #[Test]
    public function admin_user_can_read_products_category(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedOne($this->product->category);
    }

    #[Test]
    public function auth_user_can_not_read_products_category(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_read_products_category(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
