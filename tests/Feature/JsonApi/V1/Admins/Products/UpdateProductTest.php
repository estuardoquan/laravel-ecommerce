<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use LaravelJsonApi\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;

class UpdateProductTest extends TestCase
{
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()->create();
    }

    #[Test]
    public function admin_user_can_update_products_active(): void
    {
        $this->assertAttributeUpdated('active', true);
    }

    #[Test]
    public function admin_user_can_update_products_description(): void
    {
        $this->assertAttributeUpdated('description', 'string');
    }

    #[Test]
    public function admin_user_can_update_products_multiplier(): void
    {
        $this->assertAttributeUpdated('multiplier', 4);
    }

    #[Test]
    public function admin_user_can_update_products_name(): void
    {
        $this->assertAttributeUpdated('name', 'string');
    }

    #[Test]
    public function admin_user_can_update_products_slug(): void
    {
        $this->assertAttributeUpdated('slug', 'unique-slug');
    }

    #[Test]
    public function admin_user_can_not_update_products_category_relationship(): void
    {
        $category = Category::factory()->create();

        $this->update([
            'type' => 'products',
            'id' => (string) $this->product->getRouteKey(),
            'relationships' => [
                'category' => ['data' => ['type' => 'categories', 'id' => (string) $category->getRouteKey()]],
            ],
        ])->assertFetchedOne($this->product);

        $this->assertDatabaseHas('products', ['id' => $this->product->getKey(), 'category_id' => null]);
    }

    #[Test]
    public function admin_user_can_not_update_products_plus_relationship(): void
    {
        $plu = Plu::factory()->create();

        $this->update([
            'type' => 'products',
            'id' => (string) $this->product->getRouteKey(),
            'relationships' => [
                'plus' => ['data' => [['type' => 'plus', 'id' => (string) $plu->getRouteKey()]]],
            ],
        ])->assertFetchedOne($this->product);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->getKey(),
            'plu_id' => $plu->getKey(),
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_products(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->withData($this->nameChange())
            ->patch(route('v1.admins.products.update', $this->product))
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_products(): void
    {
        $this->jsonApi()
            ->withData($this->nameChange())
            ->patch(route('v1.admins.products.update', $this->product))
            ->assertErrorStatus(['status' => '401']);
    }

    private function assertAttributeUpdated(string $attribute, mixed $value): void
    {
        $expected = [
            'type' => 'products',
            'id' => (string) $this->product->getRouteKey(),
            'attributes' => [$attribute => $value],
        ];

        $this->update($expected)->assertFetchedOne($expected);

        $this->assertDatabaseHas('products', ['id' => $this->product->getKey(), $attribute => $value]);
    }

    private function update(array $data): TestResponse
    {
        Passport::actingAs($this->admin, [], 'api');

        return $this->jsonApi()
            ->expects('products')
            ->withData($data)
            ->patch(route('v1.admins.products.update', $this->product));
    }

    private function nameChange(): array
    {
        return [
            'type' => 'products',
            'id' => (string) $this->product->getRouteKey(),
            'attributes' => ['name' => 'string'],
        ];
    }
}
