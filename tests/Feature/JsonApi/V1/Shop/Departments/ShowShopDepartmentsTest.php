<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Departments;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowShopDepartmentsTest extends TestCase
{
    private Collection $departments;

    private Collection $routes;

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

        $this->routes = $this->departments->mapWithKeys(function (Department $d) {
            return [$d->active ? 'active' : 'inactive' => route('v1.shop.departments.show', $d)];
        });
    }

    #[Test]
    public function auth_user_can_not_read_inactive_shop_departments(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_shop_departments(): void
    {
        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function auth_user_can_read_active_shop_departments(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('departments')
            ->get($route)
            ->assertFetchedOne($this->departments->firstWhere('active', true));
    }

    #[Test]
    public function guest_user_can_read_active_shop_departments(): void
    {
        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('departments')
            ->get($route)
            ->assertFetchedOne($this->departments->firstWhere('active', true));
    }
}
