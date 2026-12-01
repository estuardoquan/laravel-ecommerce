<?php

namespace EQ\LaravelEcommerce\Models;

use Carbon\Carbon;
use DateTimeInterface;
use EQ\LaravelEcommerce\Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(OrderFactory::class)]
class Order extends Model
{
    use HasFactory;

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
            'created_at' => 'datetime',
        ];
    }

    /**
     * Prepare a date for array / JSON serialization.
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        return Carbon::createFromTimestamp($date->getTimestamp())->diffForHumans();
        // return $date->format('Y-m-d');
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

    public function total()
    {
        $t = 0;

        foreach ($this->orderDetails->load(['plus']) as $i => $detail) {
            foreach ($detail->plus as $j => $plu) {
                $t += $plu->price;
            }
        }
        return $t;
    }
}
