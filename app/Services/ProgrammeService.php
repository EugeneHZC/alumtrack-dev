<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Faculty;
use App\Models\Programme;
use App\Models\InstitutionRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class ProgrammeService
{
    public function getProgrammesByInstitutionId(int $id, int $userId): Collection
    {
        return Programme::withWhereHas('faculty', function ($query) use ($id) {
            $query->where('institution_id', $id);
        })->get();
    }

    public function getProgrammesByInstitutionIds(array $institutionIds, int $userId): Collection
    {
        $adminRoleId = Role::where('name', AppConstants::ROLES['ADMIN'])->first()->id;

        $adminCount = InstitutionRole::where('user_id', $userId)
            ->where('role_id', $adminRoleId)
            ->whereIn('institution_id', $institutionIds)
            ->distinct()
            ->count('institution_id');

        abort_if($adminCount !== count(array_unique($institutionIds)), Response::HTTP_FORBIDDEN, 'Unauthorized access.');

        return Programme::with('faculty.institution')
            ->whereHas('faculty', function ($query) use ($institutionIds) {
                $query->whereIn('institution_id', $institutionIds);
            })
            ->get();
    }

    private function verifyInstitutionAccess(int $institutionId, int $userId): void
    {
        $adminRoleId = Role::where('name', AppConstants::ROLES['ADMIN'])->value('id');

        $isAdmin = InstitutionRole::where('institution_id', $institutionId)
            ->where('user_id', $userId)
            ->where('role_id', $adminRoleId)
            ->exists();

        abort_if(!$isAdmin, Response::HTTP_FORBIDDEN, 'Unauthorized access.');
    }

    public function createProgramme(array $data, int $userId): Programme
    {
        $this->verifyInstitutionAccess($data['institution_id'], $userId);

        $faculty = Faculty::where('id', $data['faculty_id'])
            ->where('institution_id', $data['institution_id'])
            ->first();

        abort_if(!$faculty, Response::HTTP_UNPROCESSABLE_ENTITY, 'The selected faculty does not belong to this institution.');

        $programmeExists = Programme::where('name', $data['name'])
            ->where('code', $data['code'])
            ->where('faculty_id', $data['faculty_id'])
            ->exists();

        abort_if($programmeExists, Response::HTTP_CONFLICT, 'This programme already exists in the selected faculty.');

        return Programme::create([
            'name' => $data['name'],
            'code' => $data['code'],
            'faculty_id' => $data['faculty_id'],
        ]);
    }

    public function updateProgramme(array $data, int $programmeId, int $userId): Programme
    {
        $this->verifyInstitutionAccess($data['institution_id'], $userId);

        $programme = Programme::withWhereHas('faculty', function ($query) use ($data) {
            $query->where('institution_id', $data['institution_id']);
        })
            ->find($programmeId);

        abort_if(!$programme, Response::HTTP_NOT_FOUND, 'Programme record not found.');

        $faculty = Faculty::where('id', $data['faculty_id'])
            ->where('institution_id', $data['institution_id'])
            ->first();

        abort_if(!$faculty, Response::HTTP_UNPROCESSABLE_ENTITY, 'The selected faculty does not belong to this institution.');

        $programmesExist = Programme::where('name', $data['name'])
            ->where('code', $data['code'])
            ->where('faculty_id', $data['faculty_id'])
            ->where('id', '!=', $programmeId)
            ->exists();

        abort_if($programmesExist, Response::HTTP_CONFLICT, 'This programme already exists in the selected faculty.');

        $programme->update([
            'name' => $data['name'],
            'code' => $data['code'],
            'faculty_id' => $data['faculty_id'],
        ]);

        return $programme->refresh();
    }

    public function deleteProgramme(int $programmeId, int $userId): void
    {
        $programme = Programme::with('faculty')->find($programmeId);

        abort_if(!$programme, Response::HTTP_NOT_FOUND, 'Programme record not found.');

        $this->verifyInstitutionAccess($programme->faculty->institution_id, $userId);
        $programme->delete();
    }
}
