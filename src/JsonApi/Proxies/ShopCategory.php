<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopCategory extends Proxy
{

    /**
     * ShopCategory constructor.
     *
     * @param Model|null $Category
     */
    public function __construct(?Model $category)
    {
        parent::__construct($category ?: new (config('ecommerce.models.category'))());
    }
}
