<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopProvider extends Proxy
{

    /**
     * ShopProvider constructor.
     *
     * @param Model|null $Provider
     */
    public function __construct(?Model $provider)
    {
        parent::__construct($provider ?: new (config('ecommerce.models.provider'))());
    }
}
