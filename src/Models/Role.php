<?php

namespace EQ\LaravelEcommerce\Models;

use EQ\LaravelEcommerce\Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;

#[UseFactory(RoleFactory::class)]
class Role extends SpatieRole
{
    use HasFactory;
}
