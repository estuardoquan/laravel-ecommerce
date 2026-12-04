<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\Products;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Model;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class DetachPlusProductsTest extends TestCase
{
    private Plu $plu;

    private Model $model;

    private string $route;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->model = Product::factory()
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($this->model)
            ->create();

        $this->data =  [
            [
                'type' => $type = 'products',
                'id' => (string) $this->model->getRouteKey(),
            ]
        ];

        $this->route = route(
            "v1.admins.plus.{$type}.detach",
            $this->plu
        );
    }

    #[Test]
    public function admin_user_can_detach_plus_products_relationships(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->delete($this->route)
            ->assertNoContent();

        $this->assertDatabaseMissing('model_has_plus', [
            'model_id' => $this->model->id,
            'plu_id' => $this->plu->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_detach_products_plus_relationships(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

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
