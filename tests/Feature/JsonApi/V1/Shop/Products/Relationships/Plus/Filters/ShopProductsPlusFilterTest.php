<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products\Relationships\Plus\Filters;

use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ShopProductsPlusFilterTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->active()
            ->hasProductVariants(6)
            ->hasPlus(9)
            ->create();

        $variants =  $this->product->productVariants;
        $plus = $this->product->plus;

        $variants[0]->plus()->attach([$plus[0], $plus[1], $plus[2]]);
        $variants[1]->plus()->attach([$plus[3], $plus[4], $plus[5]]);
        $variants[2]->plus()->attach([$plus[6], $plus[7], $plus[8]]);

        $variants[3]->plus()->attach([$plus[0], $plus[3], $plus[6]]);
        $variants[4]->plus()->attach([$plus[1], $plus[4], $plus[7]]);
        $variants[5]->plus()->attach([$plus[2], $plus[5], $plus[8]]);

        $this->route = route('v1.shop.products.plus', $this->product);
    }

    #[Test]
    public function guest_user_can_filter_shop_products_plus_based_on_variants(): void
    {
        $this->withoutExceptionHandling();

        $variants = $this->product->productVariants;

        $this->jsonApi()
            ->expects('plus')
            ->filter(['variants' => [
                $variants[0]->key => $variants[0]->value,
                $variants[3]->key => $variants[3]->value,
            ]])
            ->get($this->route)
            ->assertFetchedMany([$this->product->plus[0]]);
    }
}
