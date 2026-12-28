<?php

namespace App\Helper;

use App\Constants\AppConstants;
use App\Models\InstitutionRole;
use App\Models\Role;
use Exception;
use Illuminate\Http\Response;

class Helper
{
    public static function verifyInstitutionAccess(int $institutionId, int $userId): void
    {
        $adminRoleId = Role::where('name', AppConstants::ROLES['ADMIN'])->value('id');

        $isAdmin = InstitutionRole::where('institution_id', $institutionId)
            ->where('user_id', $userId)
            ->where('role_id', $adminRoleId)
            ->exists();

        if (!$isAdmin) {
            throw new Exception('Unauthorized access.', Response::HTTP_FORBIDDEN);
        }
    }
}
