<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateDepartmentsTest extends TestCase
{
    private string $route;

    private array $attributes;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributes = [
            'active',
            'name',
            'description',
            'slug',
        ];

        $this->department = Department::factory()->create();

        $this->route = route('v1.admins.departments.update', $this->department);
    }

    #[Test]
    public function admin_user_can_update_departments_active(): void
    {
        $attribute = 'active';

        $this->department->{$attribute} = false;

        $data = ['type' => 'departments', 'id' => (string) $this->department->getRouteKey(), 'attributes' => $this->department->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('departments')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->department);

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_departments_name(): void
    {
        $attribute = 'name';

        $this->department->{$attribute} = 'string';

        $data = ['type' => 'departments', 'id' => (string) $this->department->getRouteKey(), 'attributes' => $this->department->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('departments')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->department);

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_departments_description(): void
    {
        $attribute = 'description';

        $this->department->{$attribute} = 'string';

        $data = ['type' => 'departments', 'id' => (string) $this->department->getRouteKey(), 'attributes' => $this->department->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('departments')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->department);

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_update_departments_slug(): void
    {
        $attribute = 'slug';

        $this->department->{$attribute} = 'unique-slug';

        $data = ['type' => 'departments', 'id' => (string) $this->department->getRouteKey(), 'attributes' => $this->department->only([$attribute])];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('departments')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->department);

        $this->assertDatabaseHas('departments', [
            'id' => $this->department->id,
            $attribute => $this->department->{$attribute},
        ]);
    }

    #[Test]
    public function admin_user_can_not_update_departments_products(): void
    {
        $product = Product::factory()->create();

        $related = ['products' => ['data' => [['type' => 'products', 'id' => (string) $product->getRouteKey()]]]];

        $data = ['type' => 'departments', 'id' => (string) $this->department->getRouteKey(), 'attributes' => $this->department->only($this->attributes), 'relationships' => $related];

        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('departments')
            ->withData($data)
            ->patch($this->route)
            ->assertFetchedOne($this->department);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
            'department_id' => $this->department->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_departments(): void
    {
        $this->department->name = 'string';

        $user = User::factory()->create();

        $data = ['type' => 'departments', 'id' => (string) $this->department->getRouteKey(), 'attributes' => $this->department->only($this->attributes)];

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_departments(): void
    {
        $this->department->name = 'string';

        $data = ['type' => 'departments', 'id' => (string) $this->department->getRouteKey(), 'attributes' => $this->department->only($this->attributes)];

        $this->jsonApi()
            ->withData($data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
