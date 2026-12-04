<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexCategoriesTest extends TestCase
{
    private Collection $categories;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->categories = Category::factory()
            ->count(3)
            ->state(
                new Sequence(
                    ['active' => true],
                    ['active' => false],
                )
            )->create();

        $this->route = route('v1.admins.categories.index');
    }

    #[Test]
    public function admin_user_can_index_any_categories(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedMany($this->categories);
    }

    #[Test]
    public function auth_user_can_not_index_any_categories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_any_categories(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
