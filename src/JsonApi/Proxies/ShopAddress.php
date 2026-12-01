<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class ShopAccount extends Proxy
{

    /**
     * ShopAccount constructor.
     *
     * @param Model|null $user
     */
    public function __construct(?Model $user)
    {
        parent::__construct($user ?: new (config('ecommerce.models.address'))());
    }
}
