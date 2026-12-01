<?php

namespace App\JsonApi\V1\Shop\Products;

use EQ\LaravelEcommerce\JsonApi\Proxies;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property \EQ\LaravelEcommerce\JsonApi\Proxies\ShopProduct $resource
 */
class ProductResource extends JsonApiResource
{

    /**
     * Get the resource's attributes.
     *
     * @param Request|null $request
     * @return iterable
     */
    public function attributes($request): iterable
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,
            'multiplier' => $this->multiplier,

            'default_file' => asset($this->files->pluck('path')->first()),

            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }

    /**
     * Get the resource's relationships.
     *
     * @param Request|null $request
     * @return iterable
     */
    public function relationships($request): iterable
    {
        return [
            $this->relation('category')->withData(
                static function (Proxies\ShopProduct $p) {
                    return Proxies\ShopCategory::wrap($p->category);
                }
            ),
            $this->relation('plus')->withData(
                static function (Proxies\ShopProduct $p) {
                    return Proxies\ShopPlu::wrap($p->plus);
                }
            ),
            $this->relation('variants', 'productVariants')->withData(
                static function (Proxies\ShopProduct $p) {
                    return Proxies\ShopProductVariant::wrap($p->productVariants);
                }
            ),
            $this->relation('files')->withData(
                static function (Proxies\ShopProduct $p) {
                    return Proxies\ShopFile::wrap($p->files);
                }
            )
        ];
    }

    /**
     * Get the resource's meta.
     *
     * @param \Illuminate\Http\Request|null $request
     * @return iterable
     */
    public function meta($request): iterable
    {
        return [
            'hasFiles' => $this->files->count(),
            'hasPlus' => $this->plus->count(),
            'hasVariants' => $this->productVariants->count(),
        ];
    }
}
