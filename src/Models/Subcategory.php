<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Database\Factories\SubcategoryFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(SubcategoryFactory::class)]
class Subcategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'active',
        'name',
        'description',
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
        ];
    }

    public function products()
    {
        return $this->hasMany(
            config('ecommerce.models.product'),
            'subcategory_id',
            'id'
        );
    }

    public function category()
    {
        return $this->belongsTo(
            config('ecommerce.models.category'),
            'category_id',
            'id'
        );
    }
}
