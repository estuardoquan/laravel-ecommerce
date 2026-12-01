<?php

namespace EQ\LaravelEcommerce\JsonApi\Proxies;

use App\Models\File;
use LaravelJsonApi\Eloquent\Proxy;

class ShopFile extends Proxy
{

    /**
     * ShopFile constructor.
     *
     * @param File|null $file
     */
    public function __construct(?File $file)
    {
        parent::__construct($file ?: new File());
    }
}
