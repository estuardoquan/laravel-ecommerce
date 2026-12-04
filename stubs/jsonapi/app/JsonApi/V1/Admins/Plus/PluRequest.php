<?php

namespace App\JsonApi\V1\Admins\Plus;

use EQ\Laravel\Ecommerce\Rules\Rule as CustomRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class PluRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        $model = $this->model();

        $unique = collect(['slug', 'sku'])
            ->mapWithKeys(
                function ($k) {
                    return [
                        $k => Rule::unique('plus', $k)
                    ];
                }
            );

        if ($model) {
            $unique->each(
                function ($u) use ($model) {
                    return $u->ignore($model);
                }
            );
        }

        return [
            'price' => [
                JsonApiRule::number(),
                'required',
                'decimal:0,2',
                'gt:0',
            ],
            'slug' => [
                CustomRule::slug(),
                $unique->get('slug'),
                'nullable',
                'string',
            ],
            'sku' => [
                $unique->get('sku'),
                'required',
                'string',
            ],
            'stock' => [
                JsonApiRule::integer(),
                'nullable',
                'integer',
                'gte:0',
            ],
            'products' => [
                JsonApiRule::toMany(),
            ],
            'product-variants' => [
                JsonApiRule::toMany(),
            ],
        ];
    }

    public function withValidator(Validator $validator) {}
}
