<?php

namespace EQ\LaravelEcommerce\Policies;

use EQ\LaravelEcommerce\Models\ProductVariant;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use LaravelJsonApi\Core\Store\LazyRelation;

class ProductVariantPolicy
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
     * Determine whether the user can view the models product relationship.
     */
    public function viewProduct(User $user, ProductVariant $variant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the models product relationship.
     */
    public function viewPlus(User $user, ProductVariant $variant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ProductVariant $variant): bool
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
    public function update(User $user, ProductVariant $variant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ProductVariant $variant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ProductVariant $variant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ProductVariant $variant): bool
    {
        return false;
    }

    /**
     * Determine whether the user can attach to the model's plus relationship.
     */
    public function attachPlus(
        User $user,
        ProductVariant $variant,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can detach from the model's plus relationship.
     */
    public function detachPlus(
        User $user,
        ProductVariant $variant,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can update the model's plus relationship.
     */
    public function updatePlus(
        User $user,
        ProductVariant $variant,
        LazyRelation $relation
    ): bool {
        return false;
    }
}
