<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Database\Factories\AddressFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[UseFactory(AddressFactory::class)]
class Address extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'city',
        'country',
        'latitude',
        'longitude',
        'line_1',
        'line_2',
        'state',
        'zip_code',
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
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function addressable(): MorphTo
    {
        return $this->morphTo(
            'model',
            'model_type',
            'model_id',
            'id',
        );
    }

    public function order()
    {
        return $this->morphedByMany(
            config('ecommerce.models.order'),
            'model',
            'model_has_addresses',
            'address_id',
            'model_id',
        );
    }
}
