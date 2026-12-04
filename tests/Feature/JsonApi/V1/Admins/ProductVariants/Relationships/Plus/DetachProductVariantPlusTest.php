<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DetachProductVariantPlusTest extends TestCase
{
    private Plu $plu;

    private ProductVariant $variant;

    private string $route;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()->create();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasAttached($this->plu)
            ->create();

        $this->data = [
            [
                'type' => 'plus',
                'id' => (string) $this->plu->getRouteKey()
            ]
        ];

        $this->route = route(
            'v1.admins.product-variants.plus.detach',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_detach_product_variants_plus(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_detach_product_variants_plus(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_detach_product_variants_plus(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
