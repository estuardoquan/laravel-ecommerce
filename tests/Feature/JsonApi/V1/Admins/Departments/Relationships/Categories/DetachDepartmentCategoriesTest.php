<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DetachDepartmentCategoriesTest extends TestCase
{
    private Department $department;

    private Collection $categories;

    private string $route;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::factory()
            ->create();

        $this->categories = Category::factory()
            ->for($this->department)
            ->count(2)
            ->create();

        $this->data = $this->categories->map(function (Category $p) {
            return [
                'type' => 'categories',
                'id' => (string) $p->getRouteKey(),
            ];
        })->toArray();

        $this->route = route('v1.admins.departments.categories.detach', $this->department);
    }

    #[Test]
    public function admin_user_can_detach_departments_categories_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('categories', [
            'id' => $this->categories->first()->id,
            'department_id' => $this->department->id,
        ]);

        $this->assertDatabaseMissing('categories', [
            'id' => $this->categories->last()->id,
            'department_id' => $this->department->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_dettach_departments_categories_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_dettach_departments_categories_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
