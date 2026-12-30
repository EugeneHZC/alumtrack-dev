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

    public const SECTOR = [
        'GOV' => 'Government',
        'PRIVATE' => 'Private',
        'NGO' => 'Non-government Organization',
    ];

    public const EMPLOYMENT_TYPE = [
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

    public const CONNECT_STATUS = [
        'PENDING' => 'Pending',
        'ACCEPTED' => 'Accepted'
    ];
}
