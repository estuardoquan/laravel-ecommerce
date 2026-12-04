<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowPlusProductsTest extends TestCase
{
    private Plu $plu;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()
            ->hasProducts()
            ->create();

        $this->route = route('v1.admins.plus.products.show', $this->plu);
    }

    #[Test]
    public function admin_user_can_index_plus_products_relationship(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('products')
            ->get($this->route)
            ->assertFetchedToMany($this->plu->products);
    }
    #[Test]
    public function auth_user_can_not_index_plus_products_relationship(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_plus_products_relationship(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
