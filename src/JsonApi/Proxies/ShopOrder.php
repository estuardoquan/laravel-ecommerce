<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use EQ\LaravelEcommerce\Models\Order;
use LaravelJsonApi\Eloquent\Proxy;

class ShopOrder extends Proxy
{

    /**
     * ShopOrder constructor.
     *
     * @param Order|null $order
     */
    public function __construct(?Order $order)
    {
        parent::__construct($order ?: new Order());
    }
}
