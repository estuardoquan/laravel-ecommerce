<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class AttachPlusProductsTest extends TestCase
{
    private Plu $plu;

    private Collection $models;

    private string $route;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->models = Product::factory()
            ->count(2)
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($this->models->first())
            ->create();

        $this->data =  [
            [
                'type' => $type = 'products',
                'id' => (string) $this->models->last()->getRouteKey(),
            ]
        ];

        $this->route = route(
            "v1.admins.plus.{$type}.attach",
            $this->plu
        );
    }

    #[Test]
    public function admin_user_can_attach_plus_products_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            ->assertNoContent();

        $this->assertDatabaseHas('model_has_plus', [
            'model_id' => $this->models->first()->id,
            'plu_id' => $this->plu->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_id' => $this->models->last()->id,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_attach_products_plus_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_attach_products_plus_relationships(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->post($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
