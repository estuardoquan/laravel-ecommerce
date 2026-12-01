<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopPlu extends Proxy
{

    /**
     * ShopPlu constructor.
     *
     * @param Model|null $plu
     */
    public function __construct(?Model $plu)
    {
        parent::__construct($plu ?: new (config('ecommerce.models.plu'))());
    }
}
