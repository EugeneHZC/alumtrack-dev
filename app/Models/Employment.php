<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employment extends Model
{
    /** @use HasFactory<\Database\Factories\EmploymentFactory> */
    use HasFactory;

    protected $fillable = [
        'company_name',
        'company_email',
        'company_phone',
        'job_title',
        'department',
        'address',
        'contact_person_name',
        'contact_person_email',
        'contact_person_phone',
        'job_description',
        'sector',
        'employment_type',
        'start_month',
        'start_year',
        'end_month',
        'end_year',
        'user_id',
    ];
}
