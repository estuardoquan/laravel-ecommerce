<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class AttachCategoriesProductsTest extends TestCase
{
    private Category $category;

    private Collection $products;

    private string $route;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->products = Product::factory()
            ->count(2)
            ->create();

        $this->data = $this->products->map(function (Product $p) {
            return [
                'type' => 'products',
                'id' => (string) $p->getRouteKey(),
            ];
        })->toArray();

        $this->category = Category::factory()
            ->create();

        $this->route = route('v1.admins.categories.products.attach', $this->category);
    }

    #[Test]
    public function admin_user_can_attach_categories_products_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            ->assertNoContent();

        $this->assertDatabaseHas('products', [
            'id' => $this->products->first()->id,
            'category_id' => $this->category->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $this->products->last()->id,
            'category_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_attach_categories_products_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_attach_categories_products_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
