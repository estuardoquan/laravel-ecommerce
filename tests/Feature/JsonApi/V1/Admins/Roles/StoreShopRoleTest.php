<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Roles;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Role;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StoreShopRoleTest extends TestCase
{
    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->route = route('v1.admins.roles.store');
    }

    #[Test]
    public function admin_user_can_store_shop_role(): void
    {
        $role = Role::factory()
            ->make([
                'guard_name' => 'api'
            ]);

        $data = ['type' => 'roles', 'attributes' => $role->only(['name', 'guard_name'])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('roles')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.roles.index'), ['type' => 'roles']);
    }
}
