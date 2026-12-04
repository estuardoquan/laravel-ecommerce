<?php

namespace EQ\Laravel\Ecommerce\Http\Requests\Checkout;

class ApproveRequest extends CheckoutRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'authentication_id' => ['nullable', 'string', 'max:255'],
        ];
    }
}
