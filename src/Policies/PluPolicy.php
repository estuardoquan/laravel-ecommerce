<?php

namespace EQ\Laravel\Ecommerce\Policies;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use LaravelJsonApi\Core\Store\LazyRelation;

class PluPolicy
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
    public function view(User $user, Model $plu): bool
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
    public function update(User $user, Model $plu): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Model $plu): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Model $plu): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Model $plu): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model's order details relationship.
     */
    public function viewOrderDetails(User $user, Model $plu): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model's products relationship.
     */
    public function viewProducts(User $user, Model $plu): bool
    {
        return false;
    }

    /**
     * Determine whether the user can attach to the model's products relationship.
     */
    public function attachProducts(
        User $user,
        Model $plu,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can detach from the model's products relationship.
     */
    public function detachProducts(
        User $user,
        Model $plu,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can update the model's products relationship.
     */
    public function updateProducts(
        User $user,
        Model $plu,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can view the model's product-variants relationship.
     */
    public function viewProductVariants(User $user, Model $plu): bool
    {
        return false;
    }
}
