<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeletePluTest extends TestCase
{
    private Plu $plu;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()->create();

        $this->route = route('v1.admins.plus.destroy', $this->plu);
    }

    #[Test]
    public function admin_user_can_delete_any_plu(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('plus', [
            'id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_plu(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_delete_inactive_plu(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
