<?php

namespace EQ\LaravelEcommerce\Models;

use EQ\LaravelEcommerce\Database\Factories\RoleFactory;
use EQ\LaravelEcommerce\Policies\RolePolicy;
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
