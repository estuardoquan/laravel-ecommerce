<?php

namespace EQ\LaravelEcommerce\Tests\Unit\Observers;

use App\Models\User;
use EQ\LaravelEcommerce\Models\Order;
use EQ\LaravelEcommerce\Models\OrderDetail;
use EQ\LaravelEcommerce\Models\Plu;
use EQ\LaravelEcommerce\Models\Product;
use EQ\LaravelEcommerce\Observers\OrderDetailObserver;
use EQ\LaravelEcommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;

class OrderDetailObserverTest extends TestCase
{
    /**
     * Run the observer's creating() for a detail whose JSON:API request lists $plus.
     */
    private function creating(OrderDetail $detail, Plu ...$plus): void
    {
        $this->app->instance('request', Request::create('/', 'POST', [
            'data' => ['relationships' => ['plus' => ['data' => array_map(
                fn (Plu $plu) => ['type' => 'plus', 'id' => (string) $plu->getKey()],
                $plus,
            )]]],
        ]));

        (new OrderDetailObserver)->creating($detail);
    }

    #[Test]
    public function stock_is_reduced_by_quantity_times_multiplier(): void
    {
        $order = Order::factory()->for(User::factory()->create())->create();
        $product = Product::factory()->create(['multiplier' => 3]);
        $plu = Plu::factory()->stock(100)->create();

        $detail = OrderDetail::factory()->for($order)->for($product)->make(['quantity' => 2]);

        $this->creating($detail, $plu);

        $this->assertSame(94, $plu->fresh()->stock);
    }

    #[Test]
    public function stock_is_reduced_by_quantity_when_multiplier_is_one(): void
    {
        $order = Order::factory()->for(User::factory()->create())->create();
        $product = Product::factory()->create();
        $plus = Plu::factory()->stock(50)->count(2)->create();

        $detail = OrderDetail::factory()->for($order)->for($product)->make(['quantity' => 5]);

        $this->creating($detail, ...$plus);

        $this->assertSame([45, 45], $plus->map(fn (Plu $plu) => $plu->fresh()->stock)->all());
    }

    #[Test]
    public function observers_accept_any_eloquent_model(): void
    {
        foreach (glob(__DIR__ . '/../../../src/Observers/*.php') as $file) {
            $class = 'EQ\\LaravelEcommerce\\Observers\\' . basename($file, '.php');

            foreach ((new \ReflectionClass($class))->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $type = $method->getParameters()[0]?->getType()?->getName();

                $this->assertSame(Model::class, $type, "{$class}::{$method->getName()}");
            }
        }
    }
}
