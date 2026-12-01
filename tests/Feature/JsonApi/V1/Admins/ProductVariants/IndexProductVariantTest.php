<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Admins\ProductVariants;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Product;
use EQ\LaravelEcommerce\Models\ProductVariant;
use EQ\LaravelEcommerce\Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexProductVariantTest extends TestCase
{
    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $variant = ProductVariant::factory()
            ->forProduct()
            ->create();

        $this->route = route('v1.admins.product-variants.index');
    }

    #[Test]
    public function admin_user_can_index_product_variants(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->get($this->route)
            ->assertFetchedMany(ProductVariant::all());
    }

    #[Test]
    public function auth_user_can_not_index_product_variants(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_product_variants(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
