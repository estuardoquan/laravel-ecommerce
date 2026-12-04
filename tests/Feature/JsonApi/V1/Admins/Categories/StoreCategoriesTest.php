<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StoreCategoriesTest extends TestCase
{
    private string $route;

    private array $attributes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->route = route('v1.admins.categories.store');
    }

    #[Test]
    public function admin_user_can_store_categories(): void
    {
        $category = Category::factory()
            ->make();

        $product = Product::factory()
            ->create();

        $related = ['products' => ['data' => [['type' => 'products', 'id' => (string) $product->getRouteKey()]]]];

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('categories')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.categories.index'), ['type' => 'categories']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('categories', [
            'id' => $id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $id,
        ]);
    }

    #[Test]
    public function categories_active_is_required(): void
    {
        $category = Category::factory()
            ->make([
                'active' => null,
            ]);

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function categories_active_is_json_api_boolean(): void
    {
        $category = Category::factory()
            ->make();

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        $data['attributes']['active'] = '1';

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function categories_name_is_required(): void
    {
        $category = Category::factory()
            ->make([
                'name' => null
            ]);

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function categories_description_is_nullable_if_not_present(): void
    {
        $category = Category::factory()
            ->make();

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        unset($data['attributes']['description']);

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.categories.index'), ['type' => 'categories']);
    }

    #[Test]
    public function categories_description_is_string_if_present(): void
    {
        $category = Category::factory()
            ->make([
                'description' => null
            ]);

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function categories_slug_is_required(): void
    {
        $category = Category::factory()
            ->make([
                'slug' => null
            ]);

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function categories_slug_is_unique(): void
    {
        Category::factory()->create([
            'slug' => 'unique-slug',
        ]);

        $category = Category::factory()
            ->make([
                'slug' => 'unique-slug',
            ]);

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_can_not_store_categories(): void
    {
        $category = Category::factory()
            ->make();

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_store_categories(): void
    {
        $category = Category::factory()
            ->make();

        $data = ['type' => 'categories', 'attributes' => $category->only($this->attributes)];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
