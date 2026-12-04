<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexDepartmentsCategoriesTest extends TestCase
{
    private Department $department;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::factory()
            ->hasCategories(1)
            ->create();

        $this->route = route('v1.admins.departments.categories', $this->department);
    }

    #[Test]
    public function admin_user_can_index_departments_categories(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedMany($this->department->categories);
    }

    #[Test]
    public function auth_user_can_not_index_departments_categories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_departments_categories(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
