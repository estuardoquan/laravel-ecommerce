<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\Plus\Relationships\OrderDetails;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Models\Plu;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowPlusOrderDetailsTest extends TestCase
{
    private User $user;

    private Plu $plu;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $detail = OrderDetail::factory()
            ->for(Order::factory()->for($this->user))
            ->forProduct()
            ->create();

        $this->plu = Plu::factory()
            ->hasAttached($detail)
            ->hasAttached($detail->product)
            ->create();

        $this->route = route('v1.admins.plus.order-details', $this->plu);
    }

    #[Test]
    public function admin_user_can_index_plus_order_details_relationship(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('order-details')
            ->get($this->route)
            ->assertFetchedMany($this->plu->orderDetails);
    }
    #[Test]
    public function auth_user_can_not_index_plus_order_details_relationship(): void
    {
        Passport::actingAs($this->user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_index_plus_order_details_relationship(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
