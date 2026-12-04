<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeleteProductTest extends TestCase
{
    private Product $product;

    private ProductVariant $variant;

    private Plu $plu;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()->create();

        $this->variant = ProductVariant::factory()
            ->for($this->product)
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($this->product)
            ->hasAttached($this->variant)
            ->create();

        $this->route = route('v1.admins.products.destroy', $this->product);
    }

    #[Test]
    public function admin_user_can_delete_any_products(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('products', ['id' => $this->product->getKey()]);
        $this->assertDatabaseMissing('product_variants', ['id' => $this->variant->getKey()]);
        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->getKey(),
            'plu_id' => $this->plu->getKey(),
        ]);
        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->getKey(),
            'plu_id' => $this->plu->getKey(),
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_products(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_delete_any_products(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
