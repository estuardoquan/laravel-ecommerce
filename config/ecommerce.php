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
];
