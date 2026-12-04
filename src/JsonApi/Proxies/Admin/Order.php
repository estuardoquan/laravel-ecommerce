<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Order extends Proxy
{

    /**
     * Order constructor.
     *
     * @param Model|null $order
     */
    public function __construct(?Model $order)
    {
        parent::__construct($order ?: new (config('ecommerce.models.order'))());
    }
}
