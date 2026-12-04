<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateProductsCategoryTest extends TestCase
{
    private Collection $categories;

    private Product $product;

    private array $data;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->categories = Category::factory()
            ->count(2)
            ->create();

        $this->product = Product::factory()
            ->for($this->categories->first())
            ->create();

        $this->data = ['type' => 'categories', 'id' => (string) $this->categories->last()->getRouteKey()];

        $this->route = route('v1.admins.products.category.update', $this->product);
    }

    #[Test]
    public function admin_user_can_update_products_category_relationship(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($this->data)
            ->patch($this->route)
            ->assertFetchedToOne($this->categories->last());

        $this->assertDatabaseHas('products', [
            'id' => $this->product->getKey(),
            'category_id' => $this->categories->last()->getKey(),
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_products_category_relationships(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_products_category_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
