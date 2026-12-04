<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use Illuminate\Database\Eloquent\Model;
use LaravelJsonApi\Eloquent\Proxy;

class Plu extends Proxy
{

    /**
     * Plu constructor.
     *
     * @param Model|null $plu
     */
    public function __construct(?Model $plu)
    {
        parent::__construct($plu ?: new (config('ecommerce.models.plu'))());
    }
}
