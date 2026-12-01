<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use App\Models\User;
use LaravelJsonApi\Eloquent\Proxy;

class ShopAccount extends Proxy
{

    /**
     * ShopAccount constructor.
     *
     * @param User|null $user
     */
    public function __construct(?User $user)
    {
        parent::__construct($user ?: new User());
    }
}
