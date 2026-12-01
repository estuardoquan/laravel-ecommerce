<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use EQ\LaravelEcommerce\Models\Plu;
use LaravelJsonApi\Eloquent\Proxy;

class ShopPlu extends Proxy
{

    /**
     * ShopPlu constructor.
     *
     * @param Plu|null $plu
     */
    public function __construct(?Plu $plu)
    {
        parent::__construct($plu ?: new Plu());
    }
}
