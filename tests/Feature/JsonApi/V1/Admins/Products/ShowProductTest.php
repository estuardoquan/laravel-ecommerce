<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowProductTest extends TestCase
{
    private Product $active;

    private Product $inactive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->active = Product::factory()->create(['active' => true]);
        $this->inactive = Product::factory()->create(['active' => false]);
    }

    #[Test]
    public function admin_user_can_read_any_products(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        foreach ([$this->active, $this->inactive] as $product) {
            $this->jsonApi()
                ->expects('products')
                ->get(route('v1.admins.products.show', $product))
                ->assertFetchedOne($product);
        }
    }

    #[Test]
    public function auth_user_can_not_read_any_products(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        foreach ([$this->active, $this->inactive] as $product) {
            $this->jsonApi()
                ->get(route('v1.admins.products.show', $product))
                ->assertErrorStatus(['status' => '403']);
        }
    }

    #[Test]
    public function guest_user_can_not_read_inactive_products(): void
    {
        foreach ([$this->active, $this->inactive] as $product) {
            $this->jsonApi()
                ->get(route('v1.admins.products.show', $product))
                ->assertErrorStatus(['status' => '401']);
        }
    }
}
