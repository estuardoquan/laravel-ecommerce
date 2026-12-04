<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexPlusTest extends TestCase
{
    private Plu $plus;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plus = Plu::factory()
            ->create();

        $this->route = route('v1.admins.plus.index');
    }

    #[Test]
    public function admin_user_can_index_plus(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->get($this->route)
            ->assertFetchedMany([$this->plus]);
    }

    #[Test]
    public function auth_user_can_not_index_any_plus(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_any_plus(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
