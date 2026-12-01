<?php

namespace App\JsonApi\V1\Admins\ProductVariants;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class ProductVariantRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        $model = $this->model();

        return [
            'key' => [
                'required',
                'string',
            ],
            'value' => [
                'required',
                'string',
            ],
            'product' => [
                $model ? 'filled' : 'required',
                JsonApiRule::toOne(),
            ],
            'plus' => [
                JsonApiRule::toMany(),
            ]
        ];
    }
}
