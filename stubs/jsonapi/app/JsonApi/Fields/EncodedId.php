<?php

namespace App\JsonApi\Fields;

use LaravelJsonApi\Contracts\Schema\IdEncoder;
use LaravelJsonApi\Eloquent\Fields\ID;

class EncodedId extends ID implements IdEncoder
{
    /**
     * Encode the model key to a JSON:API resource ID.
     *
     * @param string|int $modelKey
     * @return string
     */
    public function encode($modelKey): string
    {
        return $modelKey;
        // encode the model key.
    }

    /**
     * Decode the JSON:API resource ID to a model key (id).
     *
     * Implementations must return `null` if the value cannot be
     * decoded to a model key.
     *
     * @param string $resourceId
     * @return string|int|null
     */
    public function decode(string $resourceId)
    {
        dd($resourceId);

        // decode the JSON:API resource id
    }
}
