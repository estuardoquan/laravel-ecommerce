<?php

namespace EQ\Laravel\Ecommerce\Http\Controllers\Checkout;

use EQ\Laravel\Ecommerce\Http\Controllers\Controller;
use EQ\Laravel\Ecommerce\Http\Requests\Checkout\CheckoutRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/**
 * 3-D Secure challenge page of the fake gateway. Shown in an iframe by the
 * checkout page; posts its result to the parent window like the n1co page.
 */
class FakeAuthenticationController extends Controller
{
    public function __invoke(CheckoutRequest $request): Response
    {
        return response()->view('ecommerce::checkout.fake-authentication', [
            'order' => $request->checkoutOrder(),
            'authenticationId' => 'fake_auth_' . Str::random(24),
        ]);
    }
}
