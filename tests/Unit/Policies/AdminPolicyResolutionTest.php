<?php

namespace EQ\Laravel\Ecommerce\Tests\Unit\Policies;

use EQ\Laravel\Ecommerce\Models;
use EQ\Laravel\Ecommerce\Policies;
use EQ\Laravel\Ecommerce\Tests\TestCase;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class AdminPolicyResolutionTest extends TestCase
{
    public static function models(): array
    {
        return [
            'category' => [Models\Category::class, Policies\CategoryPolicy::class],
            'department' => [Models\Department::class, Policies\DepartmentPolicy::class],
            'order' => [Models\Order::class, Policies\OrderPolicy::class],
            'order detail' => [Models\OrderDetail::class, Policies\OrderDetailPolicy::class],
            'plu' => [Models\Plu::class, Policies\PluPolicy::class],
            'product' => [Models\Product::class, Policies\ProductPolicy::class],
            'product variant' => [Models\ProductVariant::class, Policies\ProductVariantPolicy::class],
            'role' => [Models\Role::class, Policies\RolePolicy::class],
        ];
    }

    #[Test]
    #[DataProvider('models')]
    public function model_declares_its_admin_policy(string $model, string $policy): void
    {
        $attributes = (new \ReflectionClass($model))->getAttributes(UsePolicy::class);

        $this->assertCount(1, $attributes);
        $this->assertSame($policy, $attributes[0]->newInstance()->class);
    }

    #[Test]
    #[DataProvider('models')]
    public function gate_resolves_the_admin_policy(string $model, string $policy): void
    {
        $this->assertInstanceOf($policy, Gate::getPolicyFor($model));
    }

    #[Test]
    #[DataProvider('models')]
    public function model_parameters_accept_any_eloquent_model(string $model, string $policy): void
    {
        foreach ((new \ReflectionClass($policy))->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            $parameter = $method->getParameters()[1] ?? null;

            if ($parameter === null || $method->getName() === 'before') {
                continue;
            }

            $this->assertSame(Model::class, $parameter->getType()?->getName(), "{$policy}::{$method->getName()}");
        }
    }
}
