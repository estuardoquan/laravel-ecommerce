<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Subcategory extends Proxy
{

    /**
     * Subcategory constructor.
     *
     * @param Model|null $subcategory
     */
    public function __construct(?Model $subcategory)
    {
        parent::__construct($subcategory ?: new (config('ecommerce.models.subcategory'))());
    }
}
