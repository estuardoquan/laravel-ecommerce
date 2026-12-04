<?php

namespace EQ\Laravel\Ecommerce\Observers;

use Illuminate\Database\Eloquent\Model;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Model $product): void
    {
        //
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Model $product): void
    {
        //
    }

    /**
     * Handle the Product "deleting" event.
     */
    public function deleting(Model $product): void
    {
        $product->plus()->detach();

        foreach ($product->productVariants as $v) {
            $v->plus()->detach();
        }
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Model $product): void
    {
        //
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Model $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Model $product): void
    {
        //
    }
}
