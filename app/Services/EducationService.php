<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Education;
use App\Models\InstitutionRole;
use App\Models\Programme;
use App\Models\Role;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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

        abort_if($educationExists, Response::HTTP_CONFLICT, 'This education history already exists.');


        $education = DB::transaction(function () use ($data, $userId) {
            $institutionId = Programme::find($data['programme_id'])->faculty->institution->id;

            InstitutionRole::firstOrCreate([
                'user_id' => $userId,
                'institution_id' => $institutionId,
                'role_id' => Role::where('name', AppConstants::ROLES['ALUMNI'])->first()->id
            ]);

            return Education::create([
                'degree' => $data['degree'],
                'start_month' => $data['start_month'],
                'start_year' => $data['start_year'],
                'end_month' => $data['end_month'] ?? null,
                'end_year' => $data['end_year'] ?? null,
                'cgpa' => $data['cgpa'],
                'programme_id' => $data['programme_id'],
                'user_id' => $userId,
            ]);
        });

        return $education;
    }

    public function updateEducation(array $data, int $id, int $userId): Education
    {
        $education = Education::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        abort_if(!$education, Response::HTTP_NOT_FOUND, 'Education history not found.');

        abort_if($education->verification_status == AppConstants::VERIFICATION_STATUS['VERIFIED'], Response::HTTP_UNPROCESSABLE_ENTITY, 'Verified education record cannot be edited anymore.');

        $educationExists = $this->checkEducationExists($data, $userId, $id);

        abort_if($educationExists, Response::HTTP_CONFLICT, 'This education history already exists.');

        DB::transaction(function () use ($data, $education, $userId) {
            $oldInstitutionId = $education->programme->faculty->institution->id;
            $institutionId = Programme::find($data['programme_id'])->faculty->institution->id;

            InstitutionRole::where('user_id', $userId)
                ->where('role_id', Role::where('name', AppConstants::ROLES['ALUMNI'])->first()->id)
                ->where('institution_id', $oldInstitutionId)
                ->update([
                    'institution_id' => $institutionId
                ]);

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
        });

        return $education;
    }

    public function deleteEducation(int $id, int $userId): void
    {
        $education = Education::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        abort_if(!$education, Response::HTTP_NOT_FOUND, 'Education history not found.');

        $education->delete();
    }

    public function verifyEducation(int $id, int $userId, string $status): Education
    {
        abort_if(!in_array($status, array_values(AppConstants::VERIFICATION_STATUS)), Response::HTTP_UNPROCESSABLE_ENTITY, 'Invalid verification status.');

        $institutionIds = $this->getStaffInstitutionIds($userId);

        $education = Education::where('id', $id)
            ->whereHas('programme.faculty', function ($query) use ($institutionIds) {
                $query->whereIn('institution_id', $institutionIds);
            })
            ->first();

        abort_if(!$education, Response::HTTP_NOT_FOUND, 'Education record not found.');

        abort_if($education->user_id == $userId, Response::HTTP_FORBIDDEN, 'Staff cannot verify their own education record.');

        $education->update([
            'verification_status' => $status
        ]);

        return $education->refresh();
    }
}
