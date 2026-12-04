<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Categories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Category;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopCategoriesTest extends TestCase
{
    private Collection $categories;

    private string $route;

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

        $this->route = route('v1.shop.categories.index');
    }

    #[Test]
    public function auth_user_can_index_active_shop_categories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedMany($this->categories->where('active', true)->values());
    }

    #[Test]
    public function guest_user_can_index_active_shop_categories(): void
    {
        $this->jsonApi()
            ->expects('categories')
            ->get($this->route)
            ->assertFetchedMany($this->categories->where('active', true)->values());
    }
}
