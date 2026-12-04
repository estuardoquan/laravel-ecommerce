<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Providers;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Provider;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopProvidersTest extends TestCase
{
    private Collection $providers;

    private string $route;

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

        $this->route = route('v1.shop.providers.index');
    }

    #[Test]
    public function auth_user_can_index_active_shop_providers(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('providers')
            ->get($this->route)
            ->assertFetchedMany($this->providers->where('active', true)->values());
    }

    #[Test]
    public function guest_user_can_index_active_shop_providers(): void
    {
        $this->jsonApi()
            ->expects('providers')
            ->get($this->route)
            ->assertFetchedMany($this->providers->where('active', true)->values());
    }
}
