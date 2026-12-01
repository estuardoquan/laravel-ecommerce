<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopOrderDetail extends Proxy
{

    /**
     * ShopOrderDetail constructor.
     *
     * @param Model|null $order_detail
     */
    public function __construct(?Model $order_detail)
    {
        parent::__construct($order_detail ?: new (config('ecommerce.models.order_detail'))());
    }
}
