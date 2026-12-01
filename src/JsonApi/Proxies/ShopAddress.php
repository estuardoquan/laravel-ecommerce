<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use EQ\LaravelEcommerce\Models\Address;
use LaravelJsonApi\Eloquent\Proxy;

class ShopAccount extends Proxy
{

    /**
     * ShopAccount constructor.
     *
     * @param Address|null $user
     */
    public function __construct(?Address $user)
    {
        parent::__construct($user ?: new Address());
    }
}
