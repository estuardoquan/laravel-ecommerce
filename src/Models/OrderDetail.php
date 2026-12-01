<?php

namespace EQ\LaravelEcommerce\Models;

use EQ\LaravelEcommerce\Database\Factories\OrderDetailFactory;
use EQ\LaravelEcommerce\Traits\HasPlu;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(OrderDetailFactory::class)]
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
