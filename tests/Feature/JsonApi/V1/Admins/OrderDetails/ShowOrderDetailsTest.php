<?php

namespace EQ\Laravel\Ecommerce\Tests\Feature\JsonApi\V1\Admins\OrderDetails;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models\Order;
use EQ\Laravel\Ecommerce\Models\OrderDetail;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class ShowOrderDetailsTest extends TestCase
{
    private OrderDetail $order_detail;

    private string $route;

    protected function setUp(): void
    {
        parent::setUp();

        $this->order_detail = OrderDetail::factory()
            ->for(Order::factory()->forUser())
            ->forProduct()
            ->hasPlus()
            ->create();

        $this->route = route('v1.admins.order-details.show', $this->order_detail);
    }

    #[Test]
    public function admin_user_can_read_any_order_details(): void
    {
        Passport::actingAs($this->admin, [], 'api');

        $this->jsonApi()
            ->expects('order-details')
            ->get($this->route)
            ->assertFetchedOne($this->order_detail);
    }

    #[Test]
    public function auth_user_can_not_read_any_order_details(): void
    {
        $user = $this->order_detail->order->user;

        Passport::actingAs($user, [], 'api');

        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '403']);
    }

    #[Test]
    public function guest_user_can_not_read_any_order_details(): void
    {
        $this->jsonApi()
            ->get($this->route)
            ->assertErrorStatus(['status' => '401']);
    }
}
