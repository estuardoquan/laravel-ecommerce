<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateProductsPlusTest extends TestCase
{
    private Collection $plus;

    private Product $product;

    private array $data;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plus = Plu::factory()
            ->count(2)
            ->create();

        $this->product = Product::factory()
            ->hasAttached($this->plus->first())
            ->create();

        $this->data = [
            ['type' => 'plus', 'id' => (string) $this->plus->last()->getRouteKey()],
        ];

        $this->route = route('v1.admins.products.plus.update', $this->product);
    }

    #[Test]
    public function admin_user_can_update_products_plus_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($this->data)
            ->patch($this->route)
            ->assertFetchedToMany([$this->plus->last()]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->getKey(),
            'plu_id' => $this->plus->first()->getKey(),
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->getKey(),
            'plu_id' => $this->plus->last()->getKey(),
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_products_plus_relationships(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_products_plus_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
