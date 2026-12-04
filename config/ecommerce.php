<?php

return [
    'models' => [
        'address' => \EQ\Laravel\Ecommerce\Models\Address::class,
        'category' => \EQ\Laravel\Ecommerce\Models\Category::class,
        'department' => \EQ\Laravel\Ecommerce\Models\Department::class,
        'order' => \EQ\Laravel\Ecommerce\Models\Order::class,
        'order_detail' => \EQ\Laravel\Ecommerce\Models\OrderDetail::class,
        'plu' => \EQ\Laravel\Ecommerce\Models\Plu::class,
        'product' => \EQ\Laravel\Ecommerce\Models\Product::class,
        'product_variant' => \EQ\Laravel\Ecommerce\Models\ProductVariant::class,
        'provider' => \EQ\Laravel\Ecommerce\Models\Provider::class,
        'subcategory' => \EQ\Laravel\Ecommerce\Models\Subcategory::class,
    ],
    'table_names' => [

        'plus' => 'plus',
        'products' => 'products',
        'product_variants' => 'product_variants',
        'model_has_plus' => 'model_has_plus',
    ],
    'column_names' => [

        /*
         * Change this if you want to name the related model primary key other than
         * `model_id`.
         *
         * For example, this would be nice if your primary keys are all UUIDs. In
         * that case, name this `model_uuid`.
         */

        'owner_morph_key' => 'model_id',

        /*
         * Change this if you want to name the related pivots other than defaults
         */

        'plu_pivot_key' => null, // default 'plu_id',



        /*
         * Change this if you want to name the related model primary key other than
         * `model_id`.
         *
         * For example, this would be nice if your primary keys are all UUIDs. In
         * that case, name this `model_uuid`.
         */

        'model_morph_key' => 'model_id',
    ],

    'events_enabled' => false,

    /* Cache-specific settings */

    'cache' => [

        'expiration_time' => \DateInterval::createFromDateString('24 hours'),

        /*
         * The cache key used to store all permissions.
         */

        'key' => 'eq.ecommerce.cache',

        'store' => 'default',
    ],

    /* Checkout */

    'checkout' => [

        /*
         * Key of the gateway in "gateways" used to add cards and charge orders.
         * "fake" refuses to run when APP_ENV is production.
         */

        'gateway' => env('ECOMMERCE_PAYMENT_GATEWAY', 'fake'),

        /*
         * ISO 4217 code used to display amounts on the checkout pages.
         */

        'currency' => env('ECOMMERCE_CURRENCY', 'GTQ'),

        /*
         * Where the customer is sent after a successful payment. "{order}" is
         * replaced with the order key. When null, the checkout page shows the
         * paid order.
         */

        'return_url' => env('ECOMMERCE_CHECKOUT_RETURN_URL'),

        'gateways' => [

            'fake' => [
                'class' => \EQ\Laravel\Ecommerce\Payments\Gateways\FakeGateway::class,
                'country_code' => null,
            ],

            'n1co' => [
                'class' => \EQ\Laravel\Ecommerce\Payments\Gateways\N1coGateway::class,
                'url' => env('N1CO_API_URL'),
                'client_id' => env('N1CO_CLIENT_ID'),
                'client_secret' => env('N1CO_CLIENT_SECRET'),
                'timeout' => 30,
            ],
        ],
    ],
];
