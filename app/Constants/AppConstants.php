<?php

namespace App\Constants;

class AppConstants
{
    public const VERIFICATION_STATUS = [
        'PENDING' => 'Pending',
        'VERIFIED' => 'Verified',
        'REJECTED' => 'Rejected',
    ];

    public const DEGREE = [
        'DIPLOMA' => 'Diploma',
        'BACHELORS' => 'Bachelors',
        'MASTERS' => 'Masters',
        'DOCTORATE' => 'Doctorate',
    ];

    public const EMPLOYMENT_STATUS = [
        'FULL_TIME' => 'Full-time',
        'PART_TIME' => 'Part-time',
        'SELF_EMPLOYED' => 'Self-employed',
        'INTERN' => 'Intern',
    ];

    public const ROLES = [
        'ADMIN' => 'Admin',
        'LECTURER' => 'Lecturer',
        'ALUMNI' => 'Alumni'
    ];
}
