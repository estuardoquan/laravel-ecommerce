<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Shop\Subcategories;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Subcategory;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class IndexShopSubcategoriesTest extends TestCase
{
    private Collection $subcategories;

    private string $route;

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

        $this->route = route('v1.shop.subcategories.index');
    }

    #[Test]
    public function auth_user_can_index_active_shop_subcategories(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->expects('subcategories')
            ->get($this->route)
            ->assertFetchedMany($this->subcategories->where('active', true)->values());
    }

    #[Test]
    public function guest_user_can_index_active_shop_subcategories(): void
    {
        $this->jsonApi()
            ->expects('subcategories')
            ->get($this->route)
            ->assertFetchedMany($this->subcategories->where('active', true)->values());
    }
}
