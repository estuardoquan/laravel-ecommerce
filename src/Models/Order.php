<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Database\Factories\OrderFactory;
use EQ\Laravel\Ecommerce\Enums\OrderStatus;
use EQ\Laravel\Ecommerce\Policies\OrderPolicy;
use EQ\Laravel\Ecommerce\Support\Money;
use EQ\Laravel\Ecommerce\Traits\HasAddreses;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(OrderFactory::class)]
#[UsePolicy(OrderPolicy::class)]
class Order extends Model
{
    use HasAddreses, HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'payment_method',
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
            'payment_method' => 'json',
            'status' => OrderStatus::class,
            'paid_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(
            config('auth.providers.users.model'),
            'user_id',
            'id',
        );
    }

    public function orderDetails()
    {
        return $this->hasMany(
            config('ecommerce.models.order_detail'),
            'order_id',
            'id',
        );
    }

    public function isPaid(): bool
    {
        return $this->status === OrderStatus::Paid;
    }

    /**
     * Order total in cents: the sum of every detail's total.
     */
    public function totalInCents(): int
    {
        return $this->orderDetails
            ->loadMissing(['plus', 'product'])
            ->sum(fn ($detail) => $detail->totalInCents());
    }

    /**
     * Order total as a decimal string, e.g. "1234.50".
     */
    public function total(): string
    {
        return Money::format($this->totalInCents());
    }
}
