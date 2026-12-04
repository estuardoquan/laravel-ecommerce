<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Users;

use App\Models\User;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexUsersTest extends TestCase
{
    private User $user;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->create();

        $address = $this->user->addresses->first();

        $this->route = route('v1.admins.users.index');
    }

    #[Test]
    public function admin_user_can_index_any_user(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('users')
            ->get($this->route)
            ->assertFetchedMany([$this->admin, $this->user]);
    }

    #[Test]
    public function auth_user_can_not_index_any_user(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_not_index_any_user(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
