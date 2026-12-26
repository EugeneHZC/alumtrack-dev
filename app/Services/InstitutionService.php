<?php

namespace App\Services;

use App\Models\Institution;
use App\Models\InstitutionRole;
use App\Models\Role;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InstitutionService
{
    public function getAllInstitutions(): Collection
    {
        return Institution::all();
    }

    public function getInstitutionsByUser(int $userId): Collection
    {
        return Institution::whereHas('admins', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();
    }

    public function createInstitution(array $data, int $userId): Institution
    {
        $institutionExists = Institution::where('email', $data['email'])
            ->where('phone_no', $data['phone_no'])
            ->where('fax_no', $data['fax_no'])
            ->where('ssm_no', $data['ssm_no'])
            ->whereHas('admins', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->exists();

        if ($institutionExists) {
            throw new Exception('Institution record already exists.', Response::HTTP_CONFLICT);
        }

        $institution = DB::transaction(function () use ($data, $userId) {
            $institution = Institution::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_no' => $data['phone_no'],
                'fax_no' => $data['fax_no'],
                'ssm_no' => $data['ssm_no'],
            ]);

            $adminRoleId = Role::where('name', 'admin')->first()->id;

            InstitutionRole::create([
                'institution_id' => $institution->id,
                'role_id' => $adminRoleId,
                'user_id' => $userId
            ]);

            return $institution;
        });

        return $institution;
    }

    public function updateInstitution(array $data, int $id, int $userId): Institution
    {
        $institution = Institution::whereHas('admins', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('id', $id)
            ->first();

        if (!$institution) {
            throw new Exception('Institution record not found.', Response::HTTP_NOT_FOUND);
        }

        $institutionExists = Institution::where(function ($query) use ($data) {
            $query->orWhere('email', $data['email'])
                ->orWhere('phone_no', $data['phone_no'])
                ->orWhere('fax_no', $data['fax_no'])
                ->orWhere('ssm_no', $data['ssm_no']);
        })
            ->whereHas('admins', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('id', '!=', $id)
            ->exists();

        if ($institutionExists) {
            throw new Exception('Institution record already exists.', Response::HTTP_CONFLICT);
        }

        $institution->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_no' => $data['phone_no'],
            'fax_no' => $data['fax_no'],
            'ssm_no' => $data['ssm_no'],
        ]);

        return $institution->refresh();
    }

    public function deleteInstitution(int $id, int $userId): void
    {
        $institution = Institution::whereHas('admins', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('id', $id)
            ->first();

        if (!$institution) {
            throw new Exception('Institution record not found.', Response::HTTP_NOT_FOUND);
        }

        $institution->delete();
    }
}
