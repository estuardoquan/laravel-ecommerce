<?php

namespace EQ\LaravelEcommerce\Observers;

use EQ\LaravelEcommerce\Models\OrderDetail;
use EQ\LaravelEcommerce\Models\Plu;

class OrderDetailObserver
{
    /**
     * Handle the OrderDetail "created" event.
     */
    public function creating(OrderDetail $detail): void
    {
        $data_plus = request()->input('data.relationships.plus.data');

        collect($data_plus)->each(
            function (array $plu) use ($detail) {
                $model = Plu::find($plu['id']);
                $model->stock = $model->stock - $detail->quantity;

                $model->save();
            }
        );
    }

    /**
     * Handle the OrderDetail "created" event.
     */
    public function created(OrderDetail $detail): void {}

    /**
     * Handle the OrderDetail "updated" event.
     */
    public function updated(OrderDetail $detail): void
    {
        //
    }

    /**
     * Handle the OrderDetail "deleting" event.
     */
    public function deleting(OrderDetail $detail): void
    {
        $detail->plus()->detach();
    }

    /**
     * Handle the OrderDetail "deleted" event.
     */
    public function deleted(OrderDetail $detail): void
    {
        //
    }

    /**
     * Handle the OrderDetail "restored" event.
     */
    public function restored(OrderDetail $detail): void
    {
        //
    }

    /**
     * Handle the OrderDetail "force deleted" event.
     */
    public function forceDeleted(OrderDetail $detail): void
    {
        //
    }
}
