<?php

namespace EQ\LaravelEcommerce\Contracts;

use EQ\LaravelEcommerce\Payments\Card;
use EQ\LaravelEcommerce\Payments\Charge;
use EQ\LaravelEcommerce\Payments\ChargeResult;
use EQ\LaravelEcommerce\Payments\PaymentException;
use EQ\LaravelEcommerce\Payments\PaymentMethod;

interface PaymentGateway
{
    /**
     * Register a card with the gateway and return a reusable reference to it.
     *
     * @param  array{id: int|string, name: ?string, email: ?string}  $customer
     *
     * @throws PaymentException
     */
    public function createPaymentMethod(Card $card, array $customer): PaymentMethod;

    /**
     * Charge a payment method.
     *
     * @throws PaymentException
     */
    public function charge(Charge $charge): ChargeResult;
}
