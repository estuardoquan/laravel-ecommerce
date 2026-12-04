<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateCategoriesProductsTest extends TestCase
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
            ->count(2)
            ->state(new Sequence(
                ['category_id' => $this->category->id],
                ['category_id' => null]
            ))->create();

        $this->data =  [
            [
                'type' => 'products',
                'id' => (string) $this->products->last()->getRouteKey(),
            ]
        ];

        $this->route = route(
            'v1.admins.categories.products.update',
            $this->category
        );
    }

    #[Test]
    public function admin_user_can_update_categories_products_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->withData($this->data)
            ->patch($this->route)
            ->assertFetchedToMany([$this->products->last()]);

        $this->assertDatabaseMissing('products', [
            'id' => $this->products->first()->id,
            'category_id' => $this->category->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $this->products->last()->id,
            'category_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_categories_products_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_categories_products_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
