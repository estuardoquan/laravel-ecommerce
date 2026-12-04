<?php

namespace EQ\Laravel\Ecommerce\Policies;

use Illuminate\Database\Eloquent\Model;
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
    public function view(User $user, Model $product): bool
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
    public function update(User $user, Model $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Model $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Model $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Model $product): bool
    {
        return false;
    }


    /**
     * Determine whether the user can view the model's category relationship.
     */
    public function viewCategory(User $user, Model $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model's category relationship.
     */
    public function updateCategory(
        User $user,
        Model $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can view the model's plus relationship.
     */
    public function viewPlus(User $user, Model $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can attach to the model's plus relationship.
     */
    public function attachPlus(
        User $user,
        Model $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can detach from the model's plus relationship.
     */
    public function detachPlus(
        User $user,
        Model $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can update the model's plus relationship.
     */
    public function updatePlus(
        User $user,
        Model $product,
        LazyRelation $relation
    ): bool {
        return false;
    }

    /**
     * Determine whether the user can view the model's variants relationship.
     */
    public function viewVariants(User $user, Model $product): bool
    {
        return false;
    }
}
