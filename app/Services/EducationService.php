<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Education;
use App\Models\InstitutionRole;
use App\Models\Role;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class EducationService
{
    private function checkEducationExists(array $data, int $userId, ?int $ignoreId = null): bool
    {
        return Education::where('degree', $data['degree'])
            ->where('start_month', $data['start_month'])
            ->where('start_year', $data['start_year'])
            ->where('end_month', $data['end_month'] ?? null)
            ->where('end_year', $data['end_year'] ?? null)
            ->where('programme_id', $data['programme_id'])
            ->where('user_id', $userId)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists();
    }

    private function getStaffInstitutionIds(int $userId): array
    {
        $staffRoleIds = Role::whereIn('name', [AppConstants::ROLES['ADMIN'], AppConstants::ROLES['LECTURER']])->pluck('id');

        return InstitutionRole::where('user_id', $userId)
            ->whereIn('role_id', $staffRoleIds)
            ->pluck('institution_id')
            ->unique()
            ->toArray();

    }

    public function getEducationForStaff(int $userId): Collection
    {
        $institutionIds = $this->getStaffInstitutionIds($userId);

        return Education::withWhereHas('programme.faculty.institution', function ($query) use ($institutionIds) {
            $query->whereIn('id', $institutionIds);
        })
            ->orderByDesc('end_year')
            ->get();
    }

    public function getEducationByUserId(int $userId): Collection
    {
        return Education::with('programme.faculty.institution')
            ->where('user_id', $userId)
            ->orderByDesc('end_year')
            ->get();
    }

    public function createEducation(array $data, int $userId): Education
    {
        $educationExists = $this->checkEducationExists($data, $userId);

        if ($educationExists) {
            throw new Exception('This education history already exists.', Response::HTTP_CONFLICT);
        }

        $education = Education::create([
            'degree' => $data['degree'],
            'start_month' => $data['start_month'],
            'start_year' => $data['start_year'],
            'end_month' => $data['end_month'] ?? null,
            'end_year' => $data['end_year'] ?? null,
            'cgpa' => $data['cgpa'],
            'programme_id' => $data['programme_id'],
            'user_id' => $userId,
        ]);

        return $education;
    }

    public function updateEducation(array $data, int $id, int $userId): Education
    {
        $education = Education::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$education) {
            throw new Exception('Education history not found.', Response::HTTP_NOT_FOUND);
        }

        if ($education->verification_status == AppConstants::VERIFICATION_STATUS['VERIFIED']) {
            throw new Exception('Verified education record cannot be edited anymore.', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $educationExists = $this->checkEducationExists($data, $userId, $id);

        if ($educationExists) {
            throw new Exception('This education history already exists.', Response::HTTP_CONFLICT);
        }

        $education->update([
            'degree' => $data['degree'],
            'start_month' => $data['start_month'],
            'start_year' => $data['start_year'],
            'end_month' => $data['end_month'] ?? null,
            'end_year' => $data['end_year'] ?? null,
            'cgpa' => $data['cgpa'],
            'verification_status' => AppConstants::VERIFICATION_STATUS['PENDING'],
            'programme_id' => $data['programme_id'],
        ]);

        return $education->refresh();
    }

    public function deleteEducation(int $id, int $userId): void
    {
        $education = Education::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$education) {
            throw new Exception('Education history not found.', Response::HTTP_NOT_FOUND);
        }

        $education->delete();
    }

    public function verifyEducation(int $id, int $userId, string $status): Education
    {
        if (!in_array($status, array_values(AppConstants::VERIFICATION_STATUS))) {
            throw new Exception('Invalid verification status.', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $institutionIds = $this->getStaffInstitutionIds($userId);

        $education = Education::where('id', $id)
            ->whereHas('programme.faculty', function ($query) use ($institutionIds) {
                $query->whereIn('institution_id', $institutionIds);
            })
            ->first();

        if (!$education) {
            throw new Exception('Education record not found.', Response::HTTP_NOT_FOUND);
        }

        if ($education->user_id == $userId) {
            throw new Exception('Staff cannot verify their own education record.', Response::HTTP_FORBIDDEN);
        }

        $education->update([
            'verification_status' => $status
        ]);

        return $education->refresh();
    }
}
