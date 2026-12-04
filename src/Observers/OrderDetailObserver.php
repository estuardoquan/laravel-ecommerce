<?php

namespace EQ\Laravel\Ecommerce\Observers;

use Illuminate\Database\Eloquent\Model;

class OrderDetailObserver
{
    /**
     * Handle the OrderDetail "created" event.
     */
    public function creating(Model $detail): void
    {
        $data_plus = request()->input('data.relationships.plus.data');

        $units = $detail->units();

        collect($data_plus)->each(
            function (array $plu) use ($units) {
                $model = config('ecommerce.models.plu')::find($plu['id']);
                $model->stock = $model->stock - $units;

                $model->save();
            }
        );
    }

    /**
     * Handle the OrderDetail "created" event.
     */
    public function created(Model $detail): void {}

    /**
     * Handle the OrderDetail "updated" event.
     */
    public function updated(Model $detail): void
    {
        //
    }

    /**
     * Handle the OrderDetail "deleting" event.
     */
    public function deleting(Model $detail): void
    {
        $detail->plus()->detach();
    }

    /**
     * Handle the OrderDetail "deleted" event.
     */
    public function deleted(Model $detail): void
    {
        //
    }

    /**
     * Handle the OrderDetail "restored" event.
     */
    public function restored(Model $detail): void
    {
        //
    }

    /**
     * Handle the OrderDetail "force deleted" event.
     */
    public function forceDeleted(Model $detail): void
    {
        //
    }
}
