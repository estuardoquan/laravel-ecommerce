<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Providers;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Provider;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowShopProvidersTest extends TestCase
{
    private Collection $providers;

    private Collection $routes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->providers = Provider::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )

            )->create();

        $this->routes = $this->providers->mapWithKeys(function (Provider $d) {
            return [$d->active ? 'active' : 'inactive' => route('v1.shop.providers.show', $d)];
        });
    }

    #[Test]
    public function auth_user_can_not_read_inactive_shop_providers(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_shop_providers(): void
    {
        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function auth_user_can_read_active_shop_providers(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('providers')
            ->get($route)
            ->assertFetchedOne($this->providers->firstWhere('active', true));
    }

    #[Test]
    public function guest_user_can_read_active_shop_providers(): void
    {
        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('providers')
            ->get($route)
            ->assertFetchedOne($this->providers->firstWhere('active', true));
    }
}
