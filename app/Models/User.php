<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_no',
        'ic_no',
        'about',
        'headline',
        'profile_image',
        'cover_image',
    ];

    protected $hidden = [
        'password',
    ];

    public function role(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }

    public function hasRole(string $name): bool
    {
        return $this->role()->where('name', $name)->exists();
    }

    public function education(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function employments(): HasMany
    {
        return $this->hasMany(Employment::class);
    }

    public function programmes(): BelongsToMany
    {
        return $this->belongsToMany(Programme::class, 'education', 'user_id', 'programme_id')
            ->withPivot([
                'id',
                'description',
                'start_month',
                'start_year',
                'end_month',
                'end_year',
                'verification_status',
            ])
            ->withTimestamps();
    }
}
