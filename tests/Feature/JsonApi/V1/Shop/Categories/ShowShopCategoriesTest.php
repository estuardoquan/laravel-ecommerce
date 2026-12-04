<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowShopCategoriesTest extends TestCase
{
    private Collection $categories;

    private Collection $routes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->categories = Category::factory()
            ->count(2)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )
            )->create();

        $this->routes = $this->categories->mapWithKeys(function (Category $d) {
            return [$d->active ? 'active' : 'inactive' => route('v1.shop.categories.show', $d)];
        });
    }

    #[Test]
    public function auth_user_can_not_read_inactive_shop_categories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function guest_user_can_not_read_inactive_shop_categories(): void
    {
        $route = $this->routes->get('inactive');

        $this->jsonApi()
            ->get($route)
            ->assertErrorStatus(['status' => '404']);
    }

    #[Test]
    public function auth_user_can_read_active_shop_categories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('categories')
            ->get($route)
            ->assertFetchedOne($this->categories->firstWhere('active', true));
    }

    #[Test]
    public function guest_user_can_read_active_shop_categories(): void
    {
        $route = $this->routes->get('active');

        $this->jsonApi()
            ->expects('categories')
            ->get($route)
            ->assertFetchedOne($this->categories->firstWhere('active', true));
    }
}
