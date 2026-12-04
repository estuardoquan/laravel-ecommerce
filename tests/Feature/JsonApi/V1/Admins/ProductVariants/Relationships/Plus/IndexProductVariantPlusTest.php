<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexProductVariantPlusTest extends TestCase
{
    private ProductVariant $variant;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $plu = Plu::factory()->create();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasAttached($plu)
            ->create();

        $this->route = route('v1.admins.product-variants.plus', $this->variant);
    }

    #[Test]
    public function admin_user_can_index_product_variants_plus(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->get($this->route)
            ->assertFetchedMany($this->variant->plus);
    }

    #[Test]
    public function auth_user_can_not_index_product_variants_plus(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_product_variants_plus(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
