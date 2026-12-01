<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Plu;
use EQ\LaravelEcommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowPluTest extends TestCase
{
    private Plu $plu;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()->create();

        $this->route = route('v1.admins.plus.show', $this->plu);
    }

    #[Test]
    public function admin_user_can_read_any_plu(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->get($this->route)
            ->assertFetchedOne($this->plu);
    }

    #[Test]
    public function auth_user_can_not_read_any_plu(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_plu(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
