<?php

namespace EQ\Laravel\Ecommerce\Observers;

use Illuminate\Database\Eloquent\Model;

class DepartmentObserver
{
    /**
     * Handle the Department "created" event.
     */
    public function created(Model $department): void
    {
        //
    }

    /**
     * Handle the Department "updated" event.
     */
    public function updated(Model $department): void
    {
        //
    }


    /**
     * Handle the Department "deleting" event.
     */
    public function deleting(Model $department): void
    {
        // 
    }

    /**
     * Handle the Department "deleted" event.
     */
    public function deleted(Model $department): void
    {
        //
    }

    /**
     * Handle the Department "restored" event.
     */
    public function restored(Model $department): void
    {
        //
    }

    /**
     * Handle the Department "force deleted" event.
     */
    public function forceDeleted(Model $department): void
    {
        //
    }
}
