<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Shop\Policies;

use EQ\Laravel\Ecommerce\JsonApi\Proxies\Shop\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Product $product): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model's department relationship.
     */
    public function viewCategory(?User $user, Product $product): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model's variants relationship.
     */
    public function viewVariants(?User $user, Product $product): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model's plus relationship.
     */
    public function viewPlus(?User $user, Product $product): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return false;
    }
}
