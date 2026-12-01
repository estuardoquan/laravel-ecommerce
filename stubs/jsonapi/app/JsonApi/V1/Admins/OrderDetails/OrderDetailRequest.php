<?php

namespace App\JsonApi\V1\Admins\OrderDetails;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class OrderDetailRequest extends ResourceRequest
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
            'quantity' => [
                JsonApiRule::integer(),
                'required',
                'integer',
                'gt:0',
            ],
            'order' => [
                JsonApiRule::toOne(),
                $model ? 'filled' : 'required',
            ],
            'product' => [
                JsonApiRule::toOne(),
                $model ? 'filled' : 'required',
            ],
            'plus' => [
                JsonApiRule::toMany(),
                $model ? 'filled' : 'required',
            ]
        ];
    }
}
