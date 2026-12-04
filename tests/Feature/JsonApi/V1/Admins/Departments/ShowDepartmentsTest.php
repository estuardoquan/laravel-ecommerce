<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowDepartmentsTest extends TestCase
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
            return [$d->active ? 'active' : 'inactive' => route('v1.admins.departments.show', $d)];
        });
    }

    #[Test]
    public function admin_user_can_read_any_departments(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $route = 'active';

        $this->jsonApi()
            ->expects('departments')
            ->get($this->routes->get($route))
            ->assertFetchedOne($this->departments->firstWhere('active', true));

        $route = 'inactive';

        $this->jsonApi()
            ->expects('departments')
            ->get($this->routes->get($route))
            ->assertFetchedOne($this->departments->firstWhere('active', false));
    }

    #[Test]
    public function auth_user_can_not_read_any_departments(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = 'active';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '403']);

        $route = 'inactive';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_read_any_departments(): void
    {
        $route = 'active';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '401']);

        $route = 'inactive';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '401']);
    }
}
