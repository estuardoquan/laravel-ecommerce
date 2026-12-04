<?php

namespace EQ\Laravel\Ecommerce\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasPlu
{
    public function plus(): BelongsToMany
    {
        return $this->morphToMany(
            config('ecommerce.models.plu'),
            'model',
            'model_has_plus',
            'model_id',
            'plu_id',
        );
    }
}
