<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Users;

use App\Models\User;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowShopUsersTest extends TestCase
{
    private Collection $users;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->users = User::factory()
            ->count(2)
            ->create();

        $user = $this->users->first();

        $this->route = route('v1.shop.users.show', $user);
    }

    #[Test]
    public function auth_user_can_read_their_own_shop_user(): void
    {
        $user = $this->users->first();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('users')
            ->get($this->route)
            ->assertFetchedOne($user);
    }

    #[Test]
    public function auth_user_can_read_their_own_shop_user_through_me_action(): void
    {
        $user = $this->users->first();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('users')
            ->get(route('v1.shop.users.whoami'))
            ->assertFetchedOne($user);
    }

    #[Test]
    public function auth_user_can_not_read_another_shop_user(): void
    {
        $user = $this->users->last();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_cant_read_any_shop_user(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
