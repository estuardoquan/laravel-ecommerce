<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowCategoriesTest extends TestCase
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
            return [$d->active ? 'active' : 'inactive' => route('v1.admins.categories.show', $d)];
        });
    }

    #[Test]
    public function admin_user_can_read_any_categories(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $route = 'active';

        $this->jsonApi()
            ->expects('categories')
            ->get($this->routes->get($route))
            ->assertFetchedOne($this->categories->firstWhere('active', true));

        $route = 'inactive';

        $this->jsonApi()
            ->expects('categories')
            ->get($this->routes->get($route))
            ->assertFetchedOne($this->categories->firstWhere('active', false));
    }

    #[Test]
    public function auth_user_can_not_read_any_categories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $route = 'active';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '403']);

        $route = 'inactive';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_read_any_categories(): void
    {
        $route = 'active';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '401']);

        $route = 'inactive';

        $this->jsonApi()
            ->get($this->routes->get($route))
            ->assertErrorStatus(['status' => '401']);
    }
}
