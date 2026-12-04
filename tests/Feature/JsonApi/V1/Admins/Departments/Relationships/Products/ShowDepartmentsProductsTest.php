<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Departments\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowDepartmentsProductsTest extends TestCase
{
    private Department $department;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::factory()
            ->has(Category::factory()
                ->hasProducts())
            ->create();

        $this->route = route('v1.admins.departments.products.show', $this->department);
    }

    #[Test]
    public function admin_user_can_index_departments_products_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->department->products);
    }

    #[Test]
    public function auth_user_can_not_index_departments_products_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_departments_products_relationships(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
