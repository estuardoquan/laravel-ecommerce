<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use LaravelJsonApi\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;

class StoreProductTest extends TestCase
{
    private array $attributes;

    protected function setUp(): void
    {
        parent::setUp();

        $product = Product::factory()->make();

        $this->attributes = [
            'name' => $product->name,
            'slug' => $product->slug,
        ];
    }

    #[Test]
    public function admin_user_can_store_products_min(): void
    {
        $id = $this->store(['type' => 'products', 'attributes' => $this->attributes])
            ->assertCreatedWithServerId($this->index(), ['type' => 'products', 'attributes' => $this->attributes])
            ->id();

        $this->assertDatabaseHas('products', [
            'id' => $id,
            'active' => false,
            'description' => null,
            'multiplier' => 1,
            'category_id' => null,
        ]);
    }

    #[Test]
    public function admin_user_can_store_products_with_description_attribute(): void
    {
        $attributes = [...$this->attributes, 'description' => 'string'];

        $id = $this->store(['type' => 'products', 'attributes' => $attributes])
            ->assertCreatedWithServerId($this->index(), ['type' => 'products', 'attributes' => $attributes])
            ->id();

        $this->assertDatabaseHas('products', ['id' => $id, 'description' => 'string']);
    }

    #[Test]
    public function admin_user_can_store_products_with_multiplier_attribute(): void
    {
        $attributes = [...$this->attributes, 'multiplier' => 4];

        $id = $this->store(['type' => 'products', 'attributes' => $attributes])
            ->assertCreatedWithServerId($this->index(), ['type' => 'products', 'attributes' => $attributes])
            ->id();

        $this->assertDatabaseHas('products', ['id' => $id, 'multiplier' => 4]);
    }

    #[Test]
    public function admin_user_can_store_products_with_category_relationship(): void
    {
        $category = Category::factory()->create();

        $id = $this->store([
            'type' => 'products',
            'attributes' => $this->attributes,
            'relationships' => [
                'category' => ['data' => ['type' => 'categories', 'id' => (string) $category->getRouteKey()]],
            ],
        ])
            ->assertCreatedWithServerId($this->index(), ['type' => 'products', 'attributes' => $this->attributes])
            ->id();

        $this->assertDatabaseHas('products', ['id' => $id, 'category_id' => $category->getKey()]);
    }

    #[Test]
    public function admin_user_can_store_products_with_plus_relationship(): void
    {
        $plu = Plu::factory()->create();

        $id = $this->store([
            'type' => 'products',
            'attributes' => $this->attributes,
            'relationships' => [
                'plus' => ['data' => [['type' => 'plus', 'id' => (string) $plu->getRouteKey()]]],
            ],
        ])
            ->assertCreatedWithServerId($this->index(), ['type' => 'products', 'attributes' => $this->attributes])
            ->id();

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $id,
            'plu_id' => $plu->getKey(),
        ]);
    }

    #[Test]
    public function products_active_is_not_read_on_create(): void
    {
        $id = $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'active' => true]])
            ->assertCreatedWithServerId($this->index(), ['type' => 'products', 'attributes' => $this->attributes])
            ->id();

        $this->assertDatabaseHas('products', ['id' => $id, 'active' => false]);
    }

    #[Test]
    public function products_active_is_json_api_boolean(): void
    {
        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'active' => '1']])
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function products_description_is_string(): void
    {
        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'description' => 1]])
            ->assertErrors(422, [['source' => ['pointer' => '/data/attributes/description']]]);
    }

    #[Test]
    public function products_multiplier_is_json_api_number(): void
    {
        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'multiplier' => '4']])
            ->assertErrors(422, [['source' => ['pointer' => '/data/attributes/multiplier']]]);
    }

    #[Test]
    public function products_multiplier_is_integer(): void
    {
        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'multiplier' => 3.99]])
            ->assertErrors(422, [['source' => ['pointer' => '/data/attributes/multiplier']]]);
    }

    #[Test]
    public function products_multiplier_is_positive(): void
    {
        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'multiplier' => -3]])
            ->assertErrors(422, [['source' => ['pointer' => '/data/attributes/multiplier']]]);
    }

    #[Test]
    public function products_name_is_required(): void
    {
        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'name' => null]])
            ->assertErrors(422, [['source' => ['pointer' => '/data/attributes/name']]]);
    }

    #[Test]
    public function products_slug_is_required(): void
    {
        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'slug' => null]])
            ->assertErrors(422, [['source' => ['pointer' => '/data/attributes/slug']]]);
    }

    #[Test]
    public function products_slug_is_unique(): void
    {
        Product::factory()->create(['slug' => 'unique-slug']);

        $this->store(['type' => 'products', 'attributes' => [...$this->attributes, 'slug' => 'unique-slug']])
            ->assertErrors(422, [['source' => ['pointer' => '/data/attributes/slug']]]);
    }

    #[Test]
    public function products_department_relationship_to_one(): void
    {
        $department = Department::factory()->create();

        $this->store([
            'type' => 'products',
            'attributes' => $this->attributes,
            'relationships' => [
                'department' => ['data' => [['type' => 'departments', 'id' => (string) $department->getRouteKey()]]],
            ],
        ])->assertErrorStatus(['status' => '400']);
    }

    #[Test]
    public function products_plus_relationship_to_many(): void
    {
        $plu = Plu::factory()->create();

        $this->store([
            'type' => 'products',
            'attributes' => $this->attributes,
            'relationships' => [
                'plus' => ['data' => ['type' => 'plus', 'id' => (string) $plu->getRouteKey()]],
            ],
        ])->assertErrorStatus(['status' => '400']);
    }

    #[Test]
    public function auth_user_can_not_store_products(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->withData(['type' => 'products', 'attributes' => $this->attributes])
            ->post(route('v1.admins.products.store'))
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_store_products(): void
    {
        $this->jsonApi()
            ->withData(['type' => 'products', 'attributes' => $this->attributes])
            ->post(route('v1.admins.products.store'))
            ->assertErrorStatus(['status' => '401']);
    }

    private function store(array $data): TestResponse
    {
        Passport::actingAs($this->admin, [], 'api');

        return $this->jsonApi()
            ->expects('products')
            ->withData($data)
            ->post(route('v1.admins.products.store'));
    }

    private function index(): string
    {
        return route('v1.admins.products.index');
    }
}
