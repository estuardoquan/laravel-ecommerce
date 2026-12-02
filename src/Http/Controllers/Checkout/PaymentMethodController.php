<?php

namespace EQ\LaravelEcommerce\Http\Controllers\Checkout;

use EQ\LaravelEcommerce\Checkout\CheckoutSession;
use EQ\LaravelEcommerce\Contracts\PaymentGateway;
use EQ\LaravelEcommerce\Http\Controllers\Checkout\Concerns\ValidatesOrderState;
use EQ\LaravelEcommerce\Http\Controllers\Controller;
use EQ\LaravelEcommerce\Http\Requests\Checkout\UpdatePaymentMethodRequest;
use EQ\LaravelEcommerce\Payments\PaymentException;
use Illuminate\Http\RedirectResponse;

class PaymentMethodController extends Controller
{
    use ValidatesOrderState;

    /**
     * Register the card with the gateway. Only the gateway's reference and the
     * masked details are kept, in the session, for this order.
     */
    public function update(UpdatePaymentMethodRequest $request, PaymentGateway $gateway): RedirectResponse
    {
        $order = $request->checkoutOrder();
        $user = $request->user();

        $this->ensurePending($order);

        try {
            $paymentMethod = $gateway->createPaymentMethod($request->card(), [
                'id' => $user->getKey(),
                'name' => $user->getAttribute('name'),
                'email' => $user->getAttribute('email'),
            ]);
        } catch (PaymentException $e) {
            throw $this->paymentError($e);
        }

        (new CheckoutSession($request->session()))->putPaymentMethod($order, $paymentMethod);

        return to_route('checkout.show', $order->getKey());
    }
}
