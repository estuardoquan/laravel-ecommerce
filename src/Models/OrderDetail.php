<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Database\Factories\OrderDetailFactory;
use EQ\Laravel\Ecommerce\Policies\OrderDetailPolicy;
use EQ\Laravel\Ecommerce\Support\Money;
use EQ\Laravel\Ecommerce\Traits\HasPlu;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(OrderDetailFactory::class)]
#[UsePolicy(OrderDetailPolicy::class)]
class OrderDetail extends Model
{
    use HasFactory, HasPlu;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'quantity'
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
            'quantity' => 'integer',
        ];
    }

    public function order()
    {
        return $this->belongsTo(
            config('ecommerce.models.order'),
            'order_id',
            'id',
        );
    }

    public function product()
    {
        return $this->belongsTo(
            config('ecommerce.models.product'),
            'product_id',
            'id'
        );
    }

    /**
     * Units taken from stock and charged: quantity times the product's multiplier.
     */
    public function units(): int
    {
        return $this->quantity * max(1, (int) ($this->product?->multiplier ?? 1));
    }

    /**
     * Price of one unit in cents: the sum of the detail's PLU prices.
     */
    public function unitPriceInCents(): int
    {
        return $this->plus->sum(fn ($plu) => Money::toCents($plu->price));
    }

    public function totalInCents(): int
    {
        return $this->unitPriceInCents() * $this->units();
    }

    // public function user()
    // {
    //     return $this->hasOneThrough(
    //         config('auth.providers.users.model'),
    //         config('ecommerce.models.order'),
    //         'id',
    //         'id',
    //         'order_id',
    //         'user_id'
    //     );
    // }
}
