<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Product extends Proxy
{

    /**
     * Product constructor.
     *
     * @param Model|null $product
     */
    public function __construct(?Model $product)
    {
        parent::__construct($product ?: new (config('ecommerce.models.product'))());
    }
}
