<?php

namespace EQ\Laravel\Ecommerce\Observers;

use Illuminate\Database\Eloquent\Model;

class ProductVariantObserver
{
    /**
     * Handle the ProductVariant "created" event.
     */
    public function created(Model $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "updated" event.
     */
    public function updated(Model $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "deleting" event.
     */
    public function deleting(Model $variant): void
    {
        $variant->plus()->detach();
    }

    /**
     * Handle the ProductVariant "deleted" event.
     */
    public function deleted(Model $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "restored" event.
     */
    public function restored(Model $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "force deleted" event.
     */
    public function forceDeleted(Model $variant): void
    {
        //
    }
}
