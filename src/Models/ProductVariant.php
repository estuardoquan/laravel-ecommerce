<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Contracts\ProductVariant as ProductVariantContract;
use EQ\Laravel\Ecommerce\Database\Factories\ProductVariantFactory;
use EQ\Laravel\Ecommerce\Policies\ProductVariantPolicy;
use EQ\Laravel\Ecommerce\Traits\HasPlu;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UseFactory(ProductVariantFactory::class)]
#[UsePolicy(ProductVariantPolicy::class)]
class ProductVariant extends Model implements ProductVariantContract
{
    use HasFactory, HasPlu;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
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
        return [];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(
            config('ecommerce.models.product'),
            'product_id',
            'id',
        );
    }
}
