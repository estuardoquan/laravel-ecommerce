<?php

namespace App\JsonApi\V1\Admins\Orders;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class OrderRequest extends ResourceRequest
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
            'user' => [
                JsonApiRule::toOne(),
                $model ? 'filled' : 'required',
            ]
        ];
    }
}
