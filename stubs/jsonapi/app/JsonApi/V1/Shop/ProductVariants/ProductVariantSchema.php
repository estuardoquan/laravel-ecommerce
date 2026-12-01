<?php

namespace App\JsonApi\V1\Shop\ProductVariants;

use EQ\LaravelEcommerce\JsonApi\Proxies\ShopProductVariant;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\Boolean;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Number;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsToMany;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\ProxySchema as Schema;

class ProductVariantSchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = ShopProductVariant::class;

    /**
     * Get the resource fields.
     *
     * @return array
     */

    // protected $defaultSort = [
    //     'key',
    //     '-default',
    //     'order',
    // ];
    // protected $defaultSort = 'order';

    public function fields(): array
    {
        return [
            ID::make('id'),

            Str::make('key')->sortable(),
            Str::make('value')->sortable(),

            Number::make('order')->sortable()->readOnly(),
            Boolean::make('default')->sortable()->readOnly(),

            DateTime::make('created_at')->sortable()->readOnly(),
            DateTime::make('updated_at')->sortable()->readOnly(),

            // BelongsTo::make('product')->type('products'),
            BelongsToMany::make('plus')->type('plus'),
        ];
    }

    /**
     * Get the resource filters.
     *
     * @return array
     */
    public function filters(): array
    {
        return [
            WhereIdIn::make($this),
        ];
    }

    /**
     * Get the resource paginator.
     *
     * @return Paginator|null
     */
    public function pagination(): ?Paginator
    {
        return PagePagination::make();
    }
}
