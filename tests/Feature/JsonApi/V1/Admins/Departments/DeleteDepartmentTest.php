<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DeleteDepartmentTest extends TestCase
{
    private Department $department;

    private Category $category;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::factory()
            ->create();

        $this->category = Category::factory()
            ->for($this->department)
            ->create();

        $this->route = route('v1.admins.departments.destroy', $this->department);
    }

    #[Test]
    public function admin_user_can_delete_any_departments(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('departments', [
            'id' => $this->department->id,
        ]);

        $this->assertDatabaseMissing('categories', [
            'department_id' => $this->department->id,
            'id' => $this->category->id,
        ]);

        $this->assertDatabaseHas('categories', [
            'department_id' => null,
            'id' => $this->category->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_delete_any_departments(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_delete_any_departments(): void
    {
        $this->jsonApi()
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
