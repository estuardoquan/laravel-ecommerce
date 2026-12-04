<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DetachCategoriesProductsTest extends TestCase
{
    private Category $category;

    private Collection $products;

    private Collection $old_products;

    private string $route;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()
            ->create();

        $this->products = Product::factory()
            ->for($this->category)
            ->count(2)
            ->create();

        $this->data = $this->products->map(function (Product $p) {
            return [
                'type' => 'products',
                'id' => (string) $p->getRouteKey(),
            ];
        })->toArray();

        $this->route = route('v1.admins.categories.products.detach', $this->category);
    }

    #[Test]
    public function admin_user_can_detach_categories_products_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('products', [
            'id' => $this->products->first()->id,
            'department_id' => $this->category->id,
        ]);

        $this->assertDatabaseMissing('products', [
            'id' => $this->products->last()->id,
            'department_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_dettach_categories_products_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_dettach_categories_products_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
