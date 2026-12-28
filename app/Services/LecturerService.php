<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Faculty;
use App\Models\FacultyLecturer;
use App\Models\InstitutionRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LecturerService
{
    private function checkInstitutionAccess(int $institutionId, int $userId): bool
    {
        return User::whereHas('institutionRoles', function ($query) use ($institutionId, $userId) {
            $query->where('name', AppConstants::ROLES['ADMIN'])
                ->where('institution_id', $institutionId)
                ->where('user_id', $userId);
        })
            ->exists();
    }

    public function getAllLecturersByInstitutionId(int $id, int $userId): Collection
    {
        $isAdmin = $this->checkInstitutionAccess($id, $userId);
        abort_if(!$isAdmin, Response::HTTP_FORBIDDEN, 'Only admins of this institution can view the lecturers of this institution.');

        return User::withWhereHas('institutionRoles', function ($query) use ($id) {
            $query->where('name', AppConstants::ROLES['LECTURER'])
                ->where('institution_id', $id);
        })
            ->with('faculty', function ($query) use ($id) {
                $query->where('faculties.institution_id', $id);
            })
            ->get();
    }

    public function getAllLecturersByInstitutionIds(array $institutionIds, int $userId): Collection
    {
        if (empty($institutionIds)) {
            return collect();
        }

        $adminRoleId = Role::where('name', AppConstants::ROLES['ADMIN'])->first()->id;

        $institutionAdminCount = InstitutionRole::where('role_id', $adminRoleId)
            ->where('user_id', $userId)
            ->whereIn('institution_id', $institutionIds)
            ->distinct()
            ->count('institution_id');

        abort_if(count(array_unique($institutionIds)) != $institutionAdminCount, Response::HTTP_FORBIDDEN, 'Only admins of these institutions can access the lecturers.');

        return User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', AppConstants::ROLES['LECTURER'])
                ->whereIn('institution_id', $institutionIds);
        })
            ->with('faculty.institution')
            ->get();
    }

    public function createLecturer(array $data, int $institutionId, int $userId): User
    {
        // check if the current user is an admin of the institution
        $isAdmin = $this->checkInstitutionAccess($institutionId, $userId);

        abort_if(!$isAdmin, Response::HTTP_FORBIDDEN, 'Only admin of this institution can add lecturer to this institution.');

        // check if faculty exists under this institution
        $facultyExists = Faculty::where('id', $data['faculty_id'])
            ->where('institution_id', $institutionId)
            ->exists();

        abort_if(!$facultyExists, Response::HTTP_UNPROCESSABLE_ENTITY, 'The selected faculty does not belong to this institution.');

        // check if the email and the phone no of lecturer is occupied
        $lecturerCredentialsTaken = User::where(function ($query) use ($data) {
            $query->where('email', $data['email'])
                ->orWhere('phone_no', $data['phone_no']);
        })
            ->where('ic_no', '!=', $data['ic_no'])
            ->exists();

        abort_if($lecturerCredentialsTaken, Response::HTTP_CONFLICT, 'The email or phone number is already taken.');

        $lecturerRoleId = Role::where('name', AppConstants::ROLES['LECTURER'])->first()->id;

        $lecturer = DB::transaction(function () use ($data, $institutionId, $lecturerRoleId) {
            // create a new lecturer user if not exists
            $lecturer = User::firstOrCreate(
                ['ic_no' => $data['ic_no']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'ic_no' => $data['ic_no'],
                    'phone_no' => $data['phone_no'],
                    'password' => password_hash(config('services.auth.default_user_password'), PASSWORD_DEFAULT),
                ]
            );

            $facultyLecturer = FacultyLecturer::firstOrCreate([
                'faculty_id' => $data['faculty_id'],
                'lecturer_id' => $lecturer->id,
            ]);

            abort_if(!$facultyLecturer->wasRecentlyCreated, Response::HTTP_CONFLICT, 'Lecturer already in the current institution.');

            $institutionRole = InstitutionRole::firstOrCreate([
                'institution_id' => $institutionId,
                'user_id' => $lecturer->id,
                'role_id' => $lecturerRoleId
            ]);

            abort_if(!$institutionRole->wasRecentlyCreated, Response::HTTP_CONFLICT, 'Lecturer already in the current institution.');

            return $lecturer;
        });

        return $lecturer;
    }

    public function removeLecturerFromInstitution(int $lecturerId, int $institutionId, int $userId): void
    {
        // check if the current user is an admin of the institution
        $isAdmin = $this->checkInstitutionAccess($institutionId, $userId);

        abort_if(!$isAdmin, Response::HTTP_FORBIDDEN, 'Only admin of this institution can remove lecturer from this institution.');

        $lecturerRoleId = Role::where('name', AppConstants::ROLES['LECTURER'])->first()->id;

        $facultyIds = Faculty::where('institution_id', $institutionId)->pluck('id');

        // delete the institution role relation between this lecturer and institution
        $deleted = DB::transaction(function () use ($facultyIds, $institutionId, $lecturerId, $lecturerRoleId) {
            $deleted = InstitutionRole::where('institution_id', $institutionId)
                ->where('role_id', $lecturerRoleId)
                ->where('user_id', $lecturerId)
                ->delete();

            FacultyLecturer::whereIn('faculty_id', $facultyIds)
                ->where('lecturer_id', $lecturerId)
                ->delete();

            return $deleted;
        });

        abort_if(!$deleted, Response::HTTP_NOT_FOUND, 'Lecturer record not found.');
    }
}
