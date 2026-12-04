<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class StoreDepartmentsTest extends TestCase
{
    private string $route;

    private array $attributes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->route = route('v1.admins.departments.store');
    }

    #[Test]
    public function admin_user_can_store_departments(): void
    {
        $department = Department::factory()
            ->make();

        $category = Category::factory()
            ->create();

        $related = ['categories' => ['data' => [['type' => 'categories', 'id' => (string) $category->getRouteKey()]]]];

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $response = $this->jsonApi()
            ->expects('departments')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.departments.index'), ['type' => 'departments']);

        $id = $response->json('data.id');

        $this->assertDatabaseHas('departments', [
            'id' => $id,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'department_id' => $id,
        ]);
    }

    #[Test]
    public function departments_active_is_required(): void
    {
        $department = Department::factory()
            ->make([
                'active' => null,
            ]);

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function departments_active_is_json_api_boolean(): void
    {
        $department = Department::factory()
            ->make();

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        $data['attributes']['active'] = '1';

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function departments_name_is_required(): void
    {
        $department = Department::factory()
            ->make([
                'name' => null
            ]);

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function departments_description_is_nullable_if_not_present(): void
    {
        $department = Department::factory()
            ->make();

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        unset($data['attributes']['description']);

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('departments')
            ->withData($data)
            ->post($this->route)
            ->assertCreatedWithServerId(route('v1.admins.departments.index'), ['type' => 'departments']);
    }

    #[Test]
    public function departments_description_is_string_if_present(): void
    {
        $department = Department::factory()
            ->make([
                'description' => null
            ]);

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function departments_slug_is_required(): void
    {
        $department = Department::factory()
            ->make([
                'slug' => null
            ]);

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function departments_slug_is_unique(): void
    {
        Department::factory()->create([
            'slug' => 'unique-slug',
        ]);

        $department = Department::factory()
            ->make([
                'slug' => 'unique-slug',
            ]);

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '422']);
    }

    #[Test]
    public function auth_user_can_not_store_departments(): void
    {
        $department = Department::factory()
            ->make();

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_store_departments(): void
    {
        $department = Department::factory()
            ->make();

        $data = ['type' => 'departments', 'attributes' => $department->only($this->attributes)];

        $this->jsonApi()
            ->withData($data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
