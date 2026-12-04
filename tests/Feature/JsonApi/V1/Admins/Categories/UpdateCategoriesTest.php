<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateCategoriesTest extends TestCase
{
    private string $route;

    private array $attributes;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->category = Category::factory()->create();

        $this->route = route('v1.admins.categories.update', $this->category);
    }

    #[Test]
    public function admin_user_can_update_categories_active(): void
    {
        $attribute = 'active';

        $this->category->{$attribute} = false;

        $data = ['type' => 'categories', 'id' => (string) $this->category->getRouteKey(), 'attributes' => $this->category->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->category);

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_categories_name(): void
    {
        $attribute = 'name';

        $this->category->{$attribute} = 'string';

        $data = ['type' => 'categories', 'id' => (string) $this->category->getRouteKey(), 'attributes' => $this->category->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->category);

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_categories_description(): void
    {
        $attribute = 'description';

        $this->category->{$attribute} = 'string';

        $data = ['type' => 'categories', 'id' => (string) $this->category->getRouteKey(), 'attributes' => $this->category->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->category);

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_categories_slug(): void
    {
        $attribute = 'slug';

        $this->category->{$attribute} = 'unique-slug';

        $data = ['type' => 'categories', 'id' => (string) $this->category->getRouteKey(), 'attributes' => $this->category->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->category);

        $this->assertDatabaseHas('categories', [
            'id' => $this->category->id,
            $attribute => $this->category->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_categories_products(): void
    {
        $product = Product::factory()->create();

        $related = ['products' => ['data' => [['type' => 'products', 'id' => (string) $product->getRouteKey()]]]];

        $data = ['type' => 'categories', 'id' => (string) $this->category->getRouteKey(), 'attributes' => $this->category->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->category);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
            'department_id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_categories(): void
    {
        $this->category->name = 'string';

        $user = User::factory()->create();

        $data = ['type' => 'categories', 'id' => (string) $this->category->getRouteKey(), 'attributes' => $this->category->only($this->attributes)];

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_categories(): void
    {
        $this->category->name = 'string';

        $data = ['type' => 'categories', 'id' => (string) $this->category->getRouteKey(), 'attributes' => $this->category->only($this->attributes)];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
