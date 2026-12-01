<?php

namespace EQ\LaravelEcommerce\Policies;

use EQ\LaravelEcommerce\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use LaravelJsonApi\Core\Store\LazyRelation;

class ProductPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->is_admin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Product $product): bool
    {
        return false;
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


    /**
     * Determine whether the user can view the model's category relationship.
     */
    public function viewCategory(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model's category relationship.
     */
    public function updateCategory(
        User $user,
        Product $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can view the model's plus relationship.
     */
    public function viewPlus(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can attach to the model's plus relationship.
     */
    public function attachPlus(
        User $user,
        Product $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can detach from the model's plus relationship.
     */
    public function detachPlus(
        User $user,
        Product $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can update the model's plus relationship.
     */
    public function updatePlus(
        User $user,
        Product $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can view the model's variants relationship.
     */
    public function viewVariants(User $user, Product $product): bool
    {
        return false;
    }
}
