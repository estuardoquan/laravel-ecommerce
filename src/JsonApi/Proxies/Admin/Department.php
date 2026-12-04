<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Department extends Proxy
{

    /**
     * Department constructor.
     *
     * @param Model|null $department
     */
    public function __construct(?Model $department)
    {
        parent::__construct($department ?: new (config('ecommerce.models.department'))());
    }
}
