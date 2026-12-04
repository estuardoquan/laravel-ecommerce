<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ProductVariant extends Proxy
{

    /**
     * ProductVariant constructor.
     *
     * @param Model|null $variant
     */
    public function __construct(?Model $variant)
    {
        parent::__construct($variant ?: new (config('ecommerce.models.product_variant'))());
    }
}
