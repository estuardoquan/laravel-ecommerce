<?php

namespace EQ\Laravel\Ecommerce\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;

trait MorphAddresses
{
    public function addresses(): MorphMany
    {
        return $this->morphMany(
            config('ecommerce.models.address'),
            'model',
            'model_type',
            'model_id',
        );
    }
}
