<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Shop\Policies;

use EQ\Laravel\Ecommerce\JsonApi\Proxies\Shop\OrderDetail;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderDetailPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, OrderDetail $order_detail): bool
    {
        return $order_detail->order->user->is($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, OrderDetail $order_detail): bool
    {
        return $order_detail->order->user->is($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, OrderDetail $order_detail): bool
    {
        return $order_detail->order->user->is($user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, OrderDetail $order_detail): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, OrderDetail $order_detail): bool
    {
        return false;
    }
}
