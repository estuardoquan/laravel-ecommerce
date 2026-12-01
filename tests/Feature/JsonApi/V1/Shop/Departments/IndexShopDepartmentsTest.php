<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Shop\Departments;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Department;
use EQ\LaravelEcommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopDepartmentsTest extends TestCase
{
    private Collection $departments;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->departments = Department::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )

            )->create();

        $this->route = route('v1.shop.departments.index');
    }

    #[Test]
    public function auth_user_can_index_active_shop_departments(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('departments')
            ->get($this->route)
            ->assertFetchedMany($this->departments->where('active', true)->values());
    }

    #[Test]
    public function guest_user_can_index_active_shop_departments(): void
    {
        $this->jsonApi()
            ->expects('departments')
            ->get($this->route)
            ->assertFetchedMany($this->departments->where('active', true)->values());
    }
}
