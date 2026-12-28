<?php

namespace App\Services;

use App\Models\Institution;
use App\Models\InstitutionRole;
use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InstitutionService
{
    private function userInstitutions(int $userId): Builder
    {
        return Institution::whereHas('admins', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        });
    }

    public function getAllInstitutions(): Collection
    {
        return Institution::where('status', 1)->get();
    }

    public function getInstitutionsByUser(int $userId): Collection
    {
        return Institution::whereHas('admins', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();
    }

    public function createInstitution(array $data, int $userId): Institution
    {
        $institutionExists = $this->userInstitutions($userId)
            ->where(function ($query) use ($data) {
                $query->orWhere('email', $data['email'])
                    ->orWhere('phone_no', $data['phone_no'])
                    ->orWhere('fax_no', $data['fax_no'])
                    ->orWhere('ssm_no', $data['ssm_no']);
            })
            ->exists();

        abort_if($institutionExists, Response::HTTP_CONFLICT, 'Email/phone number/fax number/SSM number already taken.');

        $institution = DB::transaction(function () use ($data, $userId) {
            $institution = Institution::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_no' => $data['phone_no'],
                'fax_no' => $data['fax_no'],
                'ssm_no' => $data['ssm_no'],
                'status' => true,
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
        $institution = $this->userInstitutions($userId)
            ->find($id);

        abort_if(!$institution, Response::HTTP_NOT_FOUND, 'Institution record not found.');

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

        abort_if($institutionExists, Response::HTTP_CONFLICT, 'Email/phone number/fax number/SSM number already taken.');

        $institution->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_no' => $data['phone_no'],
            'fax_no' => $data['fax_no'],
            'ssm_no' => $data['ssm_no'],
            'status' => $data['status']
        ]);

        return $institution;
    }

    public function deleteInstitution(int $id, int $userId): void
    {
        $institution = $this->userInstitutions($userId)
            ->find($id);

        abort_if(!$institution, Response::HTTP_NOT_FOUND, 'Institution record not found.');

        $institution->delete();
    }
}
