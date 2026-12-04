<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Variants;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowProductsVariantsTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->hasProductVariants()
            ->create();

        $this->route = route('v1.admins.products.variants.show', $this->product);
    }

    #[Test]
    public function admin_user_can_index_products_variants_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('product-variants')
            ->get($this->route)
            ->assertFetchedToMany($this->product->productVariants);
    }

    #[Test]
    public function auth_user_can_not_index_products_variants_relationships(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_products_variants_relationships(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
