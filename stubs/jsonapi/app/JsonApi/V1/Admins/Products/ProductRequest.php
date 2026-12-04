<?php

namespace App\JsonApi\V1\Admins\Products;

use EQ\Laravel\Ecommerce\Rules\Rule as CustomRule;
use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class ProductRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        $model = $this->model();

        $unique = Rule::unique('products', 'slug');

        if ($model) {
            $unique->ignore($model);
        }

        return [
            'active' => [
                JsonApiRule::boolean(),
            ],
            'multiplier' => [
                JsonApiRule::integer(),
                'nullable',
                'integer',
                'gte:0',
            ],
            'name' => [
                'required',
                'string'
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'slug' => [
                CustomRule::slug(),
                $unique,
                'required',
                'string',
            ],
            'category' => [
                JsonApiRule::toOne(),
            ],
            'plus' => [
                JsonApiRule::toMany(),
            ],
        ];
    }
}
