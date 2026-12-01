<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopSubcategory extends Proxy
{

    /**
     * ShopSubcategory constructor.
     *
     * @param Model|null $subcategory
     */
    public function __construct(?Model $subcategory)
    {
        parent::__construct($subcategory ?: new (config('ecommerce.models.subcategory'))());
    }
}
