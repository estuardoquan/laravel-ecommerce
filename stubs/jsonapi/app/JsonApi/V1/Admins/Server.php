<?php

namespace App\JsonApi\V1\Admins;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models;
use EQ\Laravel\Ecommerce\Observers;
use LaravelJsonApi\Core\Server\Server as BaseServer;

class Server extends BaseServer
{

    /**
     * The base URI namespace for this server.
     *
     * @var string
     */
    protected string $baseUri = 'api/v1/admins';

    /**
     * Bootstrap the server when it is handling an HTTP request.
     *
     * @return void
     */
    public function serving(): void
    {
        /**
         * Register Admin API-Only events.
         */
        Models\Order::observe(Observers\OrderObserver::class);
        Models\OrderDetail::observe(Observers\OrderDetailObserver::class);
        Models\Product::observe(Observers\ProductObserver::class);
        Models\ProductVariant::observe(Observers\ProductVariantObserver::class);
        Models\Department::observe(Observers\DepartmentObserver::class);
        /**
         * Register Shop API GlobalScopes for non-admin users.
         */
    }

    /**
     * Get the server's list of schemas.
     *
     * @return array
     */
    protected function allSchemas(): array
    {
        return [
            Addresses\AddressSchema::class,
            Categories\CategorySchema::class,
            Departments\DepartmentSchema::class,
            Orders\OrderSchema::class,
            OrderDetails\OrderDetailSchema::class,
            Products\ProductSchema::class,
            ProductVariants\ProductVariantSchema::class,
            Plus\PluSchema::class,
            Roles\RoleSchema::class,
            Users\UserSchema::class,
        ];
    }
}
