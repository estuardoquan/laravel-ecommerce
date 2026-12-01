<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopProductVariant extends Proxy
{

    /**
     * ShopProductVariant constructor.
     *
     * @param Model|null $variant
     */
    public function __construct(?Model $variant)
    {
        parent::__construct($variant ?: new (config('ecommerce.models.product_variant'))());
    }
}
