<?php

use EQ\LaravelEcommerce\Http\Controllers\Checkout\AddressController;
use EQ\LaravelEcommerce\Http\Controllers\Checkout\CheckoutController;
use EQ\LaravelEcommerce\Http\Controllers\Checkout\FakeAuthenticationController;
use EQ\LaravelEcommerce\Http\Controllers\Checkout\PaymentMethodController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('checkout/{order}')
    ->name('checkout.')
    ->group(function () {
        Route::get('/', [CheckoutController::class, 'show'])
            ->name('show');

        Route::post('address', [AddressController::class, 'store'])
            ->name('address.store');

        Route::patch('address', [AddressController::class, 'update'])
            ->name('address.update');

        Route::patch('payment', [PaymentMethodController::class, 'update'])
            ->middleware('throttle:10,1')
            ->name('payment.update');

        Route::patch('approve', [CheckoutController::class, 'approve'])
            ->middleware('throttle:10,1')
            ->name('approve');

        if (config('ecommerce.checkout.gateway') === 'fake') {
            Route::get('authentication', FakeAuthenticationController::class)
                ->name('fake-authentication');
        }
    });
