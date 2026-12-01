<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Shop\Providers\Relationships\Products;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Provider;
use EQ\LaravelEcommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopProvidersProductsTest extends TestCase
{
    private Provider $provider;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->provider = Provider::factory()
            ->active()
            ->hasProducts(
                1,
                ['active' => true]
            )->create();

        $this->route = route('v1.shop.providers.products', $this->provider);
    }

    #[Test]
    public function auth_user_can_index_shop_active_providers_active_products(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedMany($this->provider->products);
    }

    #[Test]
    public function guest_user_can_index_shop_active_providers_active_products(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedMany($this->provider->products);
    }
}
