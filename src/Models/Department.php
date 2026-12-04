<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Database\Factories\DepartmentFactory;
use EQ\Laravel\Ecommerce\Policies\DepartmentPolicy;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(DepartmentFactory::class)]
#[UsePolicy(DepartmentPolicy::class)]
class Department extends Model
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

    public function categories()
    {
        return $this->hasMany(
            config('ecommerce.models.category'),
            'department_id',
            'id'
        );
    }

    public function products()
    {
        return $this->hasManyThrough(
            config('ecommerce.models.product'),
            config('ecommerce.models.category'),
            'department_id',
            'category_id',
            'id',
            'id',
        );
    }
}
