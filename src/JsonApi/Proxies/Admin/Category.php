<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Category extends Proxy
{

    /**
     * Category constructor.
     *
     * @param Model|null $Category
     */
    public function __construct(?Model $category)
    {
        parent::__construct($category ?: new (config('ecommerce.models.category'))());
    }
}
