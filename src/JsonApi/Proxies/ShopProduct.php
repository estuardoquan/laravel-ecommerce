<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopProduct extends Proxy
{

    /**
     * ShopProduct constructor.
     *
     * @param Model|null $product
     */
    public function __construct(?Model $product)
    {
        parent::__construct($product ?: new (config('ecommerce.models.product'))());
    }
}
