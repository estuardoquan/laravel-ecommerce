<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Contracts\Product as ProductContract;
use EQ\Laravel\Ecommerce\Database\Factories\ProductFactory;
use EQ\Laravel\Ecommerce\Policies\ProductPolicy;
use EQ\Laravel\Ecommerce\Traits\HasPlu;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(ProductFactory::class)]
#[UsePolicy(ProductPolicy::class)]
class Product extends Model implements ProductContract
{
    use HasFactory, HasPlu;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'active',
        'description',
        'multiplier',
        'name',
        'slug',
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
            'active' => 'boolean',
            'bundle' => 'boolean',
            'multiplier' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(
            config('ecommerce.models.category'),
            'category_id',
            'id'
        );
    }

    public function subcategory()
    {
        return $this->belongsTo(
            config('ecommerce.models.subcategory'),
            'subcategory_id',
            'id'
        );
    }

    public function provider()
    {
        return $this->belongsTo(
            config('ecommerce.models.provider'),
            'provider_id',
            'id'
        );
    }

    public function productVariants(): HasMany
    {
        return $this->hasMany(
            config('ecommerce.models.product_variant'),
            'product_id',
            'id'
        );
    }

    #[Scope]
    public function whereNameLike(Builder $query, string $value)
    {
        $v = '%' . $value . '%';

        return $query->where('name', 'like', $v);
    }
}
