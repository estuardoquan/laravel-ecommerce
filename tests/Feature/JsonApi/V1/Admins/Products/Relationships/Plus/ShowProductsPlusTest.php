<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowProductsPlusTest extends TestCase
{
    private Product $product;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
            ->hasPlus()
            ->create();

        $this->route = route('v1.admins.products.plus.show', $this->product);
    }

    #[Test]
    public function admin_user_can_index_products_plus_relationship(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->get($this->route)
            ->assertFetchedToMany($this->product->plus);
    }

    #[Test]
    public function auth_user_can_not_index_products_plus_relationship(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_products_plus_relationship(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
