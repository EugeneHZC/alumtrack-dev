<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Faculty;
use App\Models\Programme;
use App\Models\InstitutionRole;
use App\Models\Role;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class ProgrammeService
{
    public function getProgrammesByInstitutionId(int $id): Collection
    {
        return Programme::withWhereHas('faculty', function ($query) use ($id) {
            $query->where('institution_id', $id);
        })->get();
    }

    public function getProgrammesByInstitutionIds(array $institutionIds): Collection
    {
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

        if (!$isAdmin) {
            throw new Exception('Unauthorized access.', Response::HTTP_FORBIDDEN);
        }
    }

    public function createProgramme(array $data, int $userId): Programme
    {
        $this->verifyInstitutionAccess($data['institution_id'], $userId);

        $faculty = Faculty::where('id', $data['faculty_id'])
            ->where('institution_id', $data['institution_id'])
            ->first();

        if (!$faculty) {
            throw new Exception('The selected faculty does not belong to this institution.', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $programmeExists = Programme::where('name', $data['name'])
            ->where('code', $data['code'])
            ->where('faculty_id', $data['faculty_id'])
            ->exists();

        if ($programmeExists) {
            throw new Exception('This programme already exists in the selected faculty.', Response::HTTP_CONFLICT);
        }

        return Programme::create([
            'name' => $data['name'],
            'code' => $data['code'],
            'faculty_id' => $data['faculty_id'],
        ]);
    }

    public function updateProgramme(array $data, int $programmeId, int $userId): Programme
    {
        $this->verifyInstitutionAccess($data['institution_id'], $userId);

        $programme = Programme::with('faculty')->find($programmeId) ?? throw new Exception('Programme record not found.', Response::HTTP_NOT_FOUND);

        $faculty = Faculty::where('id', $data['faculty_id'])
            ->where('institution_id', $data['institution_id'])
            ->first();

        if (!$faculty) {
            throw new Exception('The selected faculty does not belong to this institution.', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $programmesExist = Programme::where('name', $data['name'])
            ->where('code', $data['code'])
            ->where('faculty_id', $data['faculty_id'])
            ->where('id', '!=', $programmeId)
            ->exists();

        if ($programmesExist) {
            throw new Exception('This programme already exists in the selected faculty.', Response::HTTP_CONFLICT);
        }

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

        if (!$programme) {
            throw new Exception('Programme record not found.', Response::HTTP_NOT_FOUND);
        }

        $this->verifyInstitutionAccess($programme->faculty->institution_id, $userId);
        $programme->delete();
    }
}
