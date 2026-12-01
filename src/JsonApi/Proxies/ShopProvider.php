<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use EQ\LaravelEcommerce\Models\Provider;
use LaravelJsonApi\Eloquent\Proxy;

class ShopProvider extends Proxy
{

    /**
     * ShopProvider constructor.
     *
     * @param Provider|null $Provider
     */
    public function __construct(?Provider $provider)
    {
        parent::__construct($provider ?: new Provider());
    }
}
