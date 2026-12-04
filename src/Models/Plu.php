<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Contracts\Plu as PluContract;
use EQ\Laravel\Ecommerce\Database\Factories\PluFactory;
use EQ\Laravel\Ecommerce\Policies\PluPolicy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

#[UseFactory(PluFactory::class)]
#[UsePolicy(PluPolicy::class)]
class Plu extends Model implements PluContract
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'price',
        'sku',
        'slug',
        'stock',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'integer'
        ];
    }

    public function orderDetails()
    {
        return $this->morphedByMany(
            config('ecommerce.models.order_detail'),
            'model',
            'model_has_plus',
            'plu_id',
            'model_id',
        );
    }

    public function products(): MorphToMany
    {
        return $this->morphedByMany(
            config('ecommerce.models.product'),
            'model',
            'model_has_plus',
            'plu_id',
            'model_id',
        );
    }

    public function productVariants(): MorphToMany
    {
        return $this->morphedByMany(
            config('ecommerce.models.product_variant'),
            'model',
            'model_has_plus',
            'plu_id',
            'model_id',
        );
    }

    #[Scope]
    public function whereHasVariantsKeyValue(Builder $query, $value)
    {
        foreach ($value as $k => $v) {
            $query->whereHas(
                'productVariants',
                function (Builder $q) use ($k, $v) {
                    $q->where('key', '=', $k)->where('value', '=', $v);
                }
            );
        }

        return $query;
    }
}
