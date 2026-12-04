<?php

namespace EQ\Laravel\Ecommerce\Observers;

use Illuminate\Database\Eloquent\Model;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function creating(Model $order): void
    {
        //
    }
    /**
     * Handle the Order "created" event.
     */
    public function created(Model $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Model $order): void
    {
        //
    }

    /**
     * Handle the Order "deleting" event.
     */
    public function deleting(Model $order): void
    {
        foreach ($order->orderDetails as $d) {
            $d->plus()->detach();
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Model $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Model $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Model $order): void
    {
        //
    }
}
