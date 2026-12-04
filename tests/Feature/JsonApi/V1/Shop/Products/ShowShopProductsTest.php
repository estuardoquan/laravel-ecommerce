<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowShopProductsTest extends TestCase
{
    private Collection $products;

    private Collection $routes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->products = Product::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )
            )->create();

        $this->routes = $this->products->mapWithKeys(function (Product $p) {
            return [$p->active ? 'active' : 'inactive' => route('v1.shop.products.show', $p)];
        });
    }

    #[Test]
    public function auth_user_can_not_read_inactive_shop_products(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->routes->get('inactive'))
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_shop_products(): void
    {
        $this->jsonApi()
            ->get($this->routes->get('inactive'))
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function user_can_read_active_shop_products(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->routes->get('active'))
            ->assertFetchedOne($this->products->firstWhere('active', true));
    }

    #[Test]
    public function guest_user_can_read_shop_products(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->get($this->routes->get('active'))
            ->assertFetchedOne($this->products->firstWhere('active', true));
    }
}
