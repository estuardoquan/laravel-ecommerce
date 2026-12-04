<?php

namespace EQ\Laravel\Ecommerce\JsonApi\Proxies\Admin;

use App\Models\File as FileModel;
use LaravelJsonApi\Eloquent\Proxy;

class File extends Proxy
{

    /**
     * File constructor.
     *
     * @param FileModel|null $file
     */
    public function __construct(?FileModel $file)
    {
        parent::__construct($file ?: new FileModel());
    }
}
