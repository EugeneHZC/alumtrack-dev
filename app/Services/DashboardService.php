<?php

namespace App\Services;

use App\Models\Employment;
use App\Models\User;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(
        private int $userId
    ) {
    }
    public function getTotalAlumni(): int
    {
        $user = User::find($this->userId);

        if (!$user) {
            throw new Exception('User not found with given ID.', Response::HTTP_NOT_FOUND);
        }

        $institutionIds = $user->institutionRoles()
            ->where('name', 'Admin')
            ->pluck('institution_roles.institution_id');

        return User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', 'Alumni')
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })->count();
    }

    public function getEmploymentRate(): float
    {
        $user = User::find($this->userId);

        if (!$user) {
            throw new Exception('User not found with given ID.', Response::HTTP_NOT_FOUND);
        }

        $institutionIds = $user->institutionRoles()
            ->where('name', 'Admin')
            ->pluck('institution_roles.institution_id');

        $totalEmployments = User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', 'Alumni')
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })
            ->whereHas('employments', function ($query) {
                $query->whereNull('employments.end_year');
            })
            ->count();

        $totalAlumni = $this->getTotalAlumni();

        if ($totalAlumni == 0) {
            return 0;
        }

        return ($totalEmployments / $totalAlumni) * 100;
    }

    public function getTotalInstitutions(): int
    {
        $user = User::find($this->userId);

        if (!$user) {
            throw new Exception('User not found with given ID.', Response::HTTP_NOT_FOUND);
        }

        return $user->institutionRoles()
            ->where('roles.name', 'Admin')
            ->distinct()
            ->count('institution_roles.institution_id');
    }

    public function getProfilesToUpdate(): Collection
    {
        $user = User::find($this->userId);

        $institutionIds = $user->institutionRoles()
            ->where('name', 'Admin')
            ->pluck('institution_roles.institution_id');

        return User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', 'Alumni')
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })
            ->where('updated_at', '<=', now()->subMonths(11))
            ->get();
    }
}
