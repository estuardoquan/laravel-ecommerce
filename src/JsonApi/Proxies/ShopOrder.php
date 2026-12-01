<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopOrder extends Proxy
{

    /**
     * ShopOrder constructor.
     *
     * @param Model|null $order
     */
    public function __construct(?Model $order)
    {
        parent::__construct($order ?: new (config('ecommerce.models.order'))());
    }
}
