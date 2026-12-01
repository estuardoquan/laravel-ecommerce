<?php

namespace EQ\LaravelEcommerce\Policies;

use EQ\LaravelEcommerce\Models\Department;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DepartmentPolicy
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
    public function viewAny(?User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Department $department): bool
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
    public function update(User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model's products relationship.
     */
    public function viewProducts(?User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model's categories relationship.
     */
    public function viewCategories(?User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can attach the model's categories relationship.
     */
    public function attachCategories(User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can detach the model's categories relationship.
     */
    public function detachCategories(User $user, Department $department): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model's categories relationship.
     */
    public function updateCategories(User $user, Department $department): bool
    {
        return false;
    }
}
