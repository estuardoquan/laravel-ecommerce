<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\ProductVariants;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowPlusProductVariantsTest extends TestCase
{
    private Plu $plu;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($variant)
            ->hasAttached($variant->product)
            ->create();

        $this->route = route(
            'v1.admins.plus.product-variants.show',
            $this->plu
        );
    }

    #[Test]
    public function admin_user_can_index_plus_products_relationship(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->get($this->route)
            ->assertFetchedToMany($this->plu->productVariants);
    }
    #[Test]
    public function auth_user_can_not_index_plus_products_relationship(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_plus_products_relationship(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
