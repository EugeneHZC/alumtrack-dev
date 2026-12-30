<?php

namespace App\Models;

use App\Http\Controllers\InstitutionController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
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

    public function hasRole(string $role): bool
    {
        return $this->institutionRoles()->where('name', $role)->exists();
    }

    public function hasRoles(array $roles): bool
    {
        return $this->institutionRoles()->whereIn('name', $roles)->exists();
    }

    public function institutionRoles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'institution_roles', 'user_id', 'role_id')->withPivot('institution_id');
    }

    public function faculty(): HasOneThrough
    {
        return $this->hasOneThrough(Faculty::class, FacultyLecturer::class, 'lecturer_id', 'id', 'id', 'faculty_id');
    }

    public function education(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function employments(): HasMany
    {
        return $this->hasMany(Employment::class);
    }

    public function latestEmployment(): HasOne
    {
        return $this->hasOne(Employment::class)->ofMany([
            'start_year' => 'max',
            'start_month' => 'max',
            'id' => 'max'
        ], function ($query) {
            $query->whereNull('end_year');
        });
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

    public function receivedConnects(): HasMany
    {
        return $this->hasMany(AlumniConnect::class, 'recipient_id');
    }

    public function requestedConnects(): HasMany
    {
        return $this->hasMany(AlumniConnect::class, 'requester_id');
    }
}
