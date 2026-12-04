<?php

namespace App\JsonApi\V1\Shop;

use App\Models\User;
use EQ\Laravel\Ecommerce\Models;
use EQ\Laravel\Ecommerce\Observers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use LaravelJsonApi\Core\Server\Server as BaseServer;

class Server extends BaseServer
{

    /**
     * The base URI namespace for this server.
     *
     * @var string
     */
    protected string $baseUri = 'api/v1/shop';

    /**
     * Bootstrap the server when it is handling an HTTP request.
     *
     * @return void
     */
    public function serving(): void
    {
        /**
         * Register Shop API-Only events.
         */
        Models\Order::observe(Observers\OrderObserver::class);
        Models\OrderDetail::observe(Observers\OrderDetailObserver::class);

        /**
         * Register Shop API GlobalScopes.
         */
        $auth_scope = function (Builder $q) {
            $id = $q->qualifyColumn('id');
            $q->where($id, '=', Auth::id());
        };

        $active_scope = function (Builder $q) {
            $active = $q->qualifyColumn('active');
            $q->where($active, '=', 1);
        };

        $department_scope = function (Builder $q) use ($active_scope) {
            $q->where($active_scope);
            $q->where(function (Builder $q) use ($active_scope) {
                $q->whereHas('department', $active_scope);
                $q->orWhere('department_id', '=', null);
            });
        };

        $category_scope = function (Builder $q) use ($active_scope, $department_scope) {
            $q->where($active_scope);
            $q->where(function (Builder $q) use ($department_scope) {
                $q->whereHas('category', $department_scope);
                $q->orWhere('category_id', '=', null);
            });
        };

        Models\Department::addGlobalScope($active_scope);

        Models\Category::addGlobalScope($department_scope);

        Models\Subcategory::addGlobalScope($category_scope);

        Models\Provider::addGlobalScope($active_scope);

        Models\Order::addGlobalScope(function (Builder $q) use ($auth_scope) {
            $q->whereHas('user', $auth_scope);
        });

        Models\OrderDetail::addGlobalScope(function (Builder $q) use ($auth_scope) {
            $q->whereHas('order', function (Builder $q) use ($auth_scope) {
                $q->whereHas('user', $auth_scope);
            });
        });

        Models\Product::addGlobalScope(function (Builder $q) use ($active_scope, $category_scope, $department_scope) {
            $q->where($active_scope);
            $q->where(function (Builder $q) use ($active_scope, $category_scope, $department_scope) {
                $q->whereHas('category', $department_scope);
                $q->orWhere('category_id', '=', null);
                $q->whereHas('subcategory', $category_scope);
                $q->orWhere('subcategory_id', '=', null);
                $q->whereHas('provider', $active_scope);
                $q->orWhere('provider_id', '=', null);
            });
        });

        User::addGlobalScope($auth_scope);
    }

    /**
     * Get the server's list of schemas.
     *
     * @return array
     */
    protected function allSchemas(): array
    {
        return [
            Categories\CategorySchema::class,
            Departments\DepartmentSchema::class,
            Files\FileSchema::class,
            Orders\OrderSchema::class,
            OrderDetails\OrderDetailSchema::class,
            Products\ProductSchema::class,
            ProductVariants\ProductVariantSchema::class,
            Providers\ProviderSchema::class,
            Plus\PluSchema::class,
            Roles\RoleSchema::class,
            Subcategories\SubcategorySchema::class,
            Users\UserSchema::class,
        ];
    }
}
