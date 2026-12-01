<?php

namespace EQ\LaravelEcommerce\Tests\Feature\JsonApi\V1\Shop\Departments\Relationships\Products;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Category;
use EQ\LaravelEcommerce\Models\Department;
use EQ\LaravelEcommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopDepartmentsProductsRelationshipTest extends TestCase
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

        $this->route = route('v1.shop.departments.products.show', $this->department);
    }

    #[Test]
    public function auth_user_can_index_shop_departments_products_relationships(): void
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->department->products);
    }

    #[Test]
    public function guest_user_can_index_shop_departments_products_relationships(): void
    {
        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->department->products);
    }
}
