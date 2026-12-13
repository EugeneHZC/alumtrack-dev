<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstitutionRole extends Model
{
    /** @use HasFactory<\Database\Factories\InstitutionRoleFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'institution_id',
        'role_id',
    ];
}
