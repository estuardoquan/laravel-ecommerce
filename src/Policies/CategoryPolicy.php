<?php

namespace EQ\LaravelEcommerce\Policies;

use EQ\LaravelEcommerce\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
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
    public function view(User $user, Category $category): bool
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
    public function update(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model's products relationship.
     */
    public function viewProducts(?User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can attach the model's products relationship.
     */
    public function attachProducts(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can detach the model's products relationship.
     */
    public function detachProducts(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model's products relationship.
     */
    public function updateProducts(User $user, Category $category): bool
    {
        return false;
    }
}
