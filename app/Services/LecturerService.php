<?php

namespace App\Services;

use App\Models\InstitutionRole;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LecturerService
{
    public function getAllLecturersByInstitutionId(int $id): Collection
    {
        return User::withWhereHas('institutionRoles', function ($query) use ($id) {
            $query->where('name', 'Lecturer')
                ->where('institution_id', $id);
        })
            ->get();
    }

    public function createLecturer(array $data, int $institutionId): User
    {
        // check if the current user is an admin of the institution
        $isAdmin = User::whereHas('institutionRoles', function ($query) use ($institutionId) {
            $query->where('name', 'Admin')
                ->where('institution_id', $institutionId);
        })
            ->exists();

        if (!$isAdmin) {
            throw new Exception('Only admin of this institution can add lecturer to this institution.', Response::HTTP_FORBIDDEN);
        }

        $lecturerRoleId = Role::where('name', 'Lecturer')->first()->id;

        // retrieve the existing user data of the new lecturer if existed
        $lecturer = User::where(function ($query) use ($data) {
            $query->orWhere('email', $data['email'])
                ->orWhere('ic_no', $data['ic_no'])
                ->orWhere('phone_no', $data['phone_no']);
        })
            ->first();

        // check if the user was already a lecturer of the current institution (if lecturer user data exists)
        $lecturerRoleExists = InstitutionRole::where('institution_id', $institutionId)
            ->where('role_id', $lecturerRoleId)
            ->where('user_id', $lecturer->id ?? null)
            ->exists();

        if ($lecturerRoleExists) {
            throw new Exception('Lecturer record already exists.', Response::HTTP_CONFLICT);
        }

        $lecturer = DB::transaction(function () use ($data, $lecturer, $institutionId, $lecturerRoleId) {
            // create a new lecturer user if not exists
            if (!$lecturer) {
                $lecturer = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'ic_no' => $data['ic_no'],
                    'phone_no' => $data['phone_no'],
                    'password' => password_hash(env('DEFAULT_USER_PASSWORD'), PASSWORD_DEFAULT),
                ]);
            }

            InstitutionRole::create([
                'institution_id' => $institutionId,
                'user_id' => $lecturer->id,
                'role_id' => $lecturerRoleId
            ]);

            return $lecturer->refresh();
        });

        return $lecturer;
    }

    public function updateLecturer(array $data, int $lecturerId, int $institutionId): User
    {
        // check if the current user is an admin of the institution
        $isAdmin = User::whereHas('institutionRoles', function ($query) use ($institutionId) {
            $query->where('name', 'Admin')
                ->where('institution_id', $institutionId);
        })
            ->exists();

        if (!$isAdmin) {
            throw new Exception('Only admin of this institution can add lecturer to this institution.', Response::HTTP_FORBIDDEN);
        }

        // retrieve the existing lecturer user data
        $lecturer = User::whereHas('institutionRoles', function ($query) {
            $query->where('name', 'Lecturer');
        })
            ->where('id', $lecturerId)
            ->first();

        if (!$lecturer) {
            throw new Exception('Lecturer record not found.', Response::HTTP_NOT_FOUND);
        }

        // check if the lecturer info was taken
        $userExists = User::where(function ($query) use ($data) {
            $query->where('email', $data['email'])
                ->orWhere('ic_no', $data['ic_no'])
                ->orWhere('phone_no', $data['phone_no']);
        })
            ->where('id', '!=', $lecturerId)
            ->exists();

        if ($userExists) {
            throw new Exception('User info already taken (email, IC number or phone number).');
        }

        $lecturer->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'ic_no' => $data['ic_no'],
            'phone_no' => $data['phone_no'],
        ]);

        return $lecturer->refresh();
    }

    public function removeLecturerFromInstitution(int $lecturerId, int $institutionId): void
    {
        $lecturerRoleId = Role::where('name', 'Lecturer')->first()->id;

        // retrieve the existing lecturer data assigned to the current institution
        $lecturer = User::whereHas('institutionRoles', function ($query) {
            $query->where('name', 'Lecturer');
        })
            ->where('id', $lecturerId)
            ->first();

        if (!$lecturer) {
            throw new Exception('Lecturer record not found.', Response::HTTP_NOT_FOUND);
        }

        // delete the institution role relation between this lecturer and institution
        InstitutionRole::where('institution_id', $institutionId)
            ->where('role_id', $lecturerRoleId)
            ->where('user_id', $lecturerId)
            ->delete();
    }
}
