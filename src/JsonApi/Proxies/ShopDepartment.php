<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopDepartment extends Proxy
{

    /**
     * ShopDepartment constructor.
     *
     * @param Model|null $department
     */
    public function __construct(?Model $department)
    {
        parent::__construct($department ?: new (config('ecommerce.models.department'))());
    }
}
