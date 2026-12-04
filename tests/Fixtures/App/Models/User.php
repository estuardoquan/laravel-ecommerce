<?php

namespace App\Models;

use EQ\Laravel\Ecommerce\Tests\Fixtures\Factories\UserFactory;
use EQ\Laravel\Ecommerce\Traits\MorphAddresses;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[UseFactory(UserFactory::class)]
class User extends Authenticatable implements OAuthenticatable
{
    use HasApiTokens, HasFactory, HasRoles, MorphAddresses, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(
            config('ecommerce.models.order'),
            'user_id',
            'id'
        );
    }

    public function is_admin()
    {
        return $this->roles()
            ->where(function (Builder $query) {
                $query->where($query->qualifyColumn('name'), '=', 'admin')
                    ->where($query->qualifyColumn('guard_name'), '=', 'api');
            })->exists();
    }
}
