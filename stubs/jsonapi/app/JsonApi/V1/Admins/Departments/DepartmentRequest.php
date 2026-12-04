<?php

namespace App\JsonApi\V1\Admins\Departments;

use EQ\Laravel\Ecommerce\Rules\Rule as CustomRule;
use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class DepartmentRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        $model = $this->model();

        $unique = Rule::unique('departments', 'slug');

        if ($model) {
            $unique->ignore($model);
        }

        return [
            'active' => [
                JsonApiRule::boolean(),
                'required',

            ],
            'name' => [
                'required',
                'string'
            ],
            'description' => [
                'string',
            ],
            'slug' => [
                CustomRule::slug(),
                $unique,
                'required',
                'string',
            ],
            'categories' => [
                JsonApiRule::toMany(),
            ],
        ];
    }
}
