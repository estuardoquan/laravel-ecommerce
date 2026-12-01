<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use EQ\LaravelEcommerce\Models\Department;
use LaravelJsonApi\Eloquent\Proxy;

class ShopDepartment extends Proxy
{

    /**
     * ShopDepartment constructor.
     *
     * @param Department|null $department
     */
    public function __construct(?Department $department)
    {
        parent::__construct($department ?: new Department());
    }
}
