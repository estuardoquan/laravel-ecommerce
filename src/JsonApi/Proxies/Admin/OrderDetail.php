<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class OrderDetail extends Proxy
{

    /**
     * OrderDetail constructor.
     *
     * @param Model|null $order_detail
     */
    public function __construct(?Model $order_detail)
    {
        parent::__construct($order_detail ?: new (config('ecommerce.models.order_detail'))());
    }
}
