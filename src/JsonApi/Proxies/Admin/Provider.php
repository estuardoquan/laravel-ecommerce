<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Provider extends Proxy
{

    /**
     * Provider constructor.
     *
     * @param Model|null $Provider
     */
    public function __construct(?Model $provider)
    {
        parent::__construct($provider ?: new (config('ecommerce.models.provider'))());
    }
}
