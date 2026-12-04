<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Shop;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Account extends Proxy
{

    /**
     * Account constructor.
     *
     * @param Model|null $user
     */
    public function __construct(?Model $user)
    {
        parent::__construct($user ?: new (config('ecommerce.models.address'))());
    }
}
