<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Subcategories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Subcategory;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowShopSubcategoriesTest extends TestCase
{
    private Collection $subcategories;

    private Collection $routes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subcategories = Subcategory::factory()
            ->count(2)
            ->forCategory()
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )
            )->create();

        $this->routes = $this->subcategories->mapWithKeys(function (Subcategory $d) {
            return [$d->active ? 'active' : 'inactive' => route('v1.shop.subcategories.show', $d)];
        });
    }

    #[Test]
    public function auth_user_can_not_read_inactive_shop_subcategories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_shop_subcategories(): void
    {
        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function auth_user_can_read_active_shop_subcategories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('subcategories')
            ->get($route)
            ->assertFetchedOne($this->subcategories->firstWhere('active', true));
    }

    #[Test]
    public function guest_user_can_read_active_shop_subcategories(): void
    {
        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('subcategories')
            ->get($route)
            ->assertFetchedOne($this->subcategories->firstWhere('active', true));
    }
}
