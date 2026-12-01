<?php

namespace EQ\LaravelEcommerce\Observers;

use EQ\LaravelEcommerce\Models\ProductVariant;

class ProductVariantObserver
{
    /**
     * Handle the ProductVariant "created" event.
     */
    public function created(ProductVariant $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "updated" event.
     */
    public function updated(ProductVariant $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "deleting" event.
     */
    public function deleting(ProductVariant $variant): void
    {
        $variant->plus()->detach();
    }

    /**
     * Handle the ProductVariant "deleted" event.
     */
    public function deleted(ProductVariant $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "restored" event.
     */
    public function restored(ProductVariant $variant): void
    {
        //
    }

    /**
     * Handle the ProductVariant "force deleted" event.
     */
    public function forceDeleted(ProductVariant $variant): void
    {
        //
    }
}
