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
        'state',
        'country',
        'job_title',
        'start_month',
        'start_year',
        'end_month',
        'end_year',
        'employment_status',
        'user_id',
    ];
}
