<?php

namespace EQ\Laravel\Ecommerce\Models;

use EQ\Laravel\Ecommerce\Database\Factories\RoleFactory;
use EQ\Laravel\Ecommerce\Policies\RolePolicy;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;

#[UseFactory(RoleFactory::class)]
#[UsePolicy(RolePolicy::class)]
class Role extends SpatieRole
{
    use HasFactory;
}
