<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Departments\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Models\Department;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopDepartmentsProductsTest extends TestCase
{
    private Department $department;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::factory()
            ->active()
            ->has(
                Category::factory()
                    ->active()
                    ->hasProducts(
                        1,
                        ['active' => true]
                    )
            )->create();

        $this->route = route('v1.shop.departments.products', $this->department);
    }

    #[Test]
    public function auth_user_can_index_shop_active_departments_active_products(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedMany($this->department->products);
    }

    #[Test]
    public function guest_user_can_index_shop_active_departments_active_products(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedMany($this->department->products);
    }
}
