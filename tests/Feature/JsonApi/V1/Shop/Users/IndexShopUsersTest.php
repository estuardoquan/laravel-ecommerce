<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Users;

use App\Models\User;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopUsersTest extends TestCase
{
    private Collection $users;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->users = User::factory()
            ->count(2)
            ->create();

        $this->route = route('v1.shop.users.index');
    }

    #[Test]
    public function auth_user_can_index_their_own_shop_user(): void
    {
        $user = $this->users->first();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('users')
            ->get($this->route)
            ->assertFetchedMany([$user]);
    }

    #[Test]
    public function guest_user_can_not_index_any_shop_user(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
