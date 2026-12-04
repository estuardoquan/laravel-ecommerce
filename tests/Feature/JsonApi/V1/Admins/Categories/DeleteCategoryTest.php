<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeleteCategoryTest extends TestCase
{
    private Category $category;

    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()
            ->create();

        $this->product = Product::factory()
            ->for($this->category)
            ->create();

        $this->route = route('v1.admins.categories.destroy', $this->category);
    }

    #[Test]
    public function admin_user_can_delete_any_categories(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('categories', [
            'id' => $this->category->id,
        ]);

        $this->assertDatabaseMissing('products', [
            'category_id' => $this->category->id,
            'id' => $this->product->id,
        ]);

        $this->assertDatabaseHas('products', [
            'category_id' => null,
            'id' => $this->product->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_categories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_delete_any_categories(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
