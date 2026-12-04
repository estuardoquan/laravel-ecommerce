<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateDepartmentsCategoriesTest extends TestCase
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
            ->count(2)
            ->state(new Sequence(
                ['department_id' => $this->department->id],
                ['department_id' => null]
            ))->create();

        $this->data =  [
            [
                'type' => 'categories',
                'id' => (string) $this->categories->last()->getRouteKey(),
            ]
        ];

        $this->route = route(
            'v1.admins.departments.categories.update',
            $this->department
        );
    }

    #[Test]
    public function admin_user_can_update_departments_categories_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->withData($this->data)
            ->patch($this->route)
            ->assertFetchedToMany([$this->categories->last()]);

        $this->assertDatabaseMissing('categories', [
            'id' => $this->categories->first()->id,
            'department_id' => $this->department->id,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $this->categories->last()->id,
            'department_id' => $this->department->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_departments_categories_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_departments_categories_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
