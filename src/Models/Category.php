<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Database\Factories\CategoryFactory;
use EQ\Laravel\Ecommerce\Policies\CategoryPolicy;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(CategoryFactory::class)]
#[UsePolicy(CategoryPolicy::class)]
class Category extends Model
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
            'category_id',
            'id'
        );
    }

    public function subcategories()
    {
        return $this->hasMany(
            config('ecommerce.models.subcategory'),
            'category_id',
            'id'
        );
    }

    public function department()
    {
        return $this->belongsTo(
            config('ecommerce.models.department'),
            'department_id',
            'id'
        );
    }
}
