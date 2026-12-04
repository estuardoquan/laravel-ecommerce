<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use App\Models\User;
use LaravelJsonApi\Eloquent\Proxy;

class Account extends Proxy
{

    /**
     * Account constructor.
     *
     * @param User|null $user
     */
    public function __construct(?User $user)
    {
        parent::__construct($user ?: new User());
    }
}
