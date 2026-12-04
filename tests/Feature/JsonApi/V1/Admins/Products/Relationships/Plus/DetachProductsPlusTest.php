<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Products\Relationships\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DetachProductsPlusTest extends TestCase
{
    private Plu $plu;

    private Product $product;

    private array $data;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plu = Plu::factory()->create();

        $this->product = Product::factory()
            ->hasAttached($this->plu)
            ->create();

        $this->data = [
            ['type' => 'plus', 'id' => (string) $this->plu->getRouteKey()],
        ];

        $this->route = route('v1.admins.products.plus.detach', $this->product);
    }

    #[Test]
    public function admin_user_can_detach_products_plus_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => Product::class,
            'model_id' => $this->product->getKey(),
            'plu_id' => $this->plu->getKey(),
        ]);
    }

    #[Test]
    public function auth_user_can_not_detach_products_plus_relationships(): void
    {
        Passport::actingAs(User::factory()->create(), [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_detach_products_plus_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
