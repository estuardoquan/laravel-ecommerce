<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShopProductsPlusRelationshipTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->active()
            ->hasProductVariants()
            ->hasPlus()
            ->create();

        $variant =  $this->product->productVariants->first();
        $plu = $this->product->plus->first();

        $plu->productVariants()->attach($variant);

        $this->route = route('v1.shop.products.plus.show', $this->product);
    }

    #[Test]
    public function auth_user_can_index_shop_products_plus_relationship(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->get($this->route)
            ->assertFetchedToMany($this->product->plus);
    }

    #[Test]
    public function guest_user_can_index_shop_products_plus_relationship(): void
    {
        $this->jsonApi()
            ->expects('plus')
            ->get($this->route)
            ->assertFetchedToMany($this->product->plus);
    }
}
