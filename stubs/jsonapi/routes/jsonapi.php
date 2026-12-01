<?php

use App\Http\Controllers\Api\V1\Users\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;
use LaravelJsonApi\Laravel\Routing\ActionRegistrar;
use LaravelJsonApi\Laravel\Routing\Relationships;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;

JsonApiRoute::server('v1.shop')
    ->prefix('v1/shop')
    ->resources(function (ResourceRegistrar $server): void {

        Route::name('check')
            ->get('/check', function (Request $request) {
                if ($check = Auth::guard('api')->check()) {
                    $auth = [
                        'check' => $check,
                        'id' => $request->user()->id,
                    ];
                }
                return response()->json([
                    'response' => 'success',
                    'auth' => $auth ?? null,
                ]);
            });

        $server->resource('categories', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('products')->readOnly();
                $relationship->hasOne('department')->readOnly();
            })->readOnly();


        $server->resource('departments', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('categories')->readOnly();
                $relationship->hasMany('products')->readOnly();
            })->readOnly();

        /**
         * Still unsure if there should be a route to index/show images;
         * Images could be requested through relationships like productVariants
         */
        $server->resource('files', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                //
            })->only('show');

        $server->resource('orders', JsonApiController::class)->except('update')
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship) {
                $relationship->hasMany('order-details')->readOnly();
            });

        $server->resource('order-details', JsonApiController::class)
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('order')->readOnly();
                $relationship->hasOne('product')->readOnly();
                $relationship->hasMany('plus')->readOnly();
            });

        $server->resource('products', JsonApiController::class)
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('category')
                    ->readOnly();
                $relationship->hasMany('plus')
                    ->readOnly();
                $relationship->hasMany('variants')
                    ->readOnly();
            })->readOnly();

        $server->resource('providers', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('products')->readOnly();
            })->readOnly();

        $server->resource('subcategories', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('products')->readOnly();
                $relationship->hasOne('category')->readOnly();
            })->readOnly();

        $server->resource('users', UserController::class)
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('orders')->readOnly();
            })->actions(function (ActionRegistrar $actions) {
                $actions->get('whoami');
            })->readOnly();
    });

JsonApiRoute::server('v1.admins')
    ->prefix('v1/admins')
    ->middleware('auth:api')
    ->resources(function (ResourceRegistrar $server): void {
        $server->resource('categories', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('products');
                $relationship->hasOne('department');
            });

        $server->resource('departments', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('categories');
                $relationship->hasMany('products')->readOnly();
            });

        $server->resource('orders', JsonApiController::class)->except('update')
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('user');
                $relationship->hasMany('order-details')->readOnly();
                $relationship->hasMany('addresses');
            });

        $server->resource('order-details', JsonApiController::class)
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('order')->readOnly();
                $relationship->hasOne('product')->readOnly();
                $relationship->hasMany('plus')->readOnly();
            });

        $server->resource('plus', JsonApiController::class)
            ->relationships(function (Relationships $relationship) {
                $relationship->hasMany('products')->except('update');
                $relationship->hasMany('product-variants')->except('update');
                $relationship->hasMany('order-details')->readOnly();
            });

        $server->resource('products', JsonApiController::class)
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('category');
                $relationship->hasMany('plus');
                $relationship->hasMany('variants')->readOnly();
            });

        $server->resource('product-variants', JsonApiController::class)->relationships(function (Relationships $relationship): void {
            $relationship->hasOne('product')->readOnly();
            $relationship->hasMany('plus');
        });

        $server->resource('roles', JsonApiController::class);

        $server->resource('users', JsonApiController::class)->readOnly()
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('orders')->readOnly();
                $relationship->hasMany('addresses')->readOnly();
            });
    });
