<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\ProductVariants\Relationships\Plus;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UpdateProductVariantPlusTest extends TestCase
{
    private Collection $plus;

    private ProductVariant $variant;

    private string $route;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plus = Plu::factory()
            ->count(2)
            ->create();

        $this->variant = ProductVariant::factory()
            ->forProduct()
            ->hasAttached($this->plus->first())
            ->create();

        $this->data = [
            [
                'type' => 'plus',
                'id' => (string) $this->plus->last()->getRouteKey()
            ]
        ];

        $this->route = route(
            'v1.admins.product-variants.plus.update',
            $this->variant
        );
    }

    #[Test]
    public function admin_user_can_update_product_variants_plus(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('plus')
            ->withData($this->data)
            ->patch($this->route)
            ->assertFetchedToMany([$this->plus->last()]);

        $this->assertDatabaseMissing('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $this->plus->first()->id,
        ]);

        $this->assertDatabaseHas('model_has_plus', [
            'model_type' => ProductVariant::class,
            'model_id' => $this->variant->id,
            'plu_id' => $this->plus->last()->id,
        ]);
    }

    #[Test]
    public function auth_user_can_not_update_product_variants_plus(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_update_product_variants_plus(): void
    {
        $this->jsonApi()
            ->withData($this->data)
            ->patch($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
