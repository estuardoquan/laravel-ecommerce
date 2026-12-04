<?php

namespace EQ\Laravel\Ecommerce\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasAddreses
{
    public function addresses(): BelongsToMany
    {
        return $this->morphToMany(
            config('ecommerce.models.address'),
            'model',
            'model_has_addresses',
            'model_id',
            'address_id',
        );
    }
}
