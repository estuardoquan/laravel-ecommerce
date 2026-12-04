<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\ProductVariants;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeleteProductVariantTest extends TestCase
{
    private ProductVariant $variant;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->route = route(
            'v1.admins.product-variants.destroy',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_delete_product_variants(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('product_variants', [
            'id' => $this->variant->id,
        ]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_product_variants(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_delete_product_variants(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
