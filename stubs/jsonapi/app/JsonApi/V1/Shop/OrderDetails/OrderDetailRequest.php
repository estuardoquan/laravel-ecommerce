<?php

namespace App\JsonApi\V1\Shop\OrderDetails;

use EQ\Laravel\Ecommerce\Models\Product;
use EQ\Laravel\Ecommerce\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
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
        $data = $this->validationData();
        $quantity = $data['quantity'] ?? 0;

        return [
            'quantity' => [
                JsonApiRule::integer(),
                'required',
                'integer',
                'gt:0',
            ],
            'order.id' => [
                Rule::exists('orders', 'id')->where('user_id', Auth::id())
            ],
            'order' => [
                JsonApiRule::toOne(),
                $model ? 'filled' : 'required',
            ],
            'product' => [
                JsonApiRule::toOne(),
                $model ? 'filled' : 'required',
            ],
            'plus.*.id' => [
                Rule::exists('plus', 'id')->where(function ($q) use ($quantity) {
                    $q->where('stock', '>=', $quantity);
                }),
            ],
            'plus' => [
                JsonApiRule::toMany(),
                $model ? 'filled' : 'required',
            ]
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param \Illuminate\Validation\Validator $validator
     * @return void
     */
    public function withValidator(Validator $validator)
    {
        if ($this->isCreating()) {
            $validator->after(function (Validator $validator) {
                $data = $this->validationData();

                $plus = $data['plus'] ?? null;
                $product = $data['product'] ?? null;

                if (!$plus) {
                    $validator->errors()->add(
                        'plus',
                        'Invalid values'
                    );
                    return;
                }

                if (!$product) {
                    $validator->errors()->add(
                        'product',
                        'Invalid values'
                    );
                    return;
                }

                $product_variant = new ProductVariant();

                $product_variant_query = $product_variant::where(
                    'product_id',
                    $product['id']
                );

                if ($product_variant_query->exists()) {
                    $variant_key_count = $product_variant_query
                        ->get()
                        ->groupBy('key')
                        ->count();

                    $query_count = $product_variant_query->where(
                        function ($q) use ($plus) {
                            foreach ($plus as $p) {
                                $id = $p['id'];
                                $q->whereHas(
                                    'plus',
                                    function ($q) use ($id) {
                                        $q->where('id', $id);
                                    }
                                );
                            }
                        }
                    )->count();

                    if ($variant_key_count !== $query_count) {
                        $validator->errors()->add(
                            'plus',
                            'Invalid values'
                        );
                    }
                } else {
                    $product_plus_count = Product::find($product['id'])
                        ->plus
                        ->count();

                    if ($product_plus_count !== count($plus)) {
                        $validator->errors()->add(
                            'plus',
                            'Invalid values'
                        );
                    }
                }
            });
        }
    }
}
