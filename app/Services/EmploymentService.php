<?php

namespace App\Services;

use App\Models\Employment;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class EmploymentService
{
    private function checkEmploymentExists(array $data, int $userId, ?int $ignoreId = null): bool
    {
        return Employment::where('user_id', $userId)
            ->where('company_name', $data['company_name'])
            ->where('state', $data['state'])
            ->where('country', $data['country'])
            ->where('job_title', $data['job_title'])
            ->where('start_month', $data['start_month'])
            ->where('start_year', $data['start_year'])
            ->where('employment_status', $data['employment_status'])
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists();
    }
    public function getEmploymentByUserId(int $userId): Collection
    {
        return Employment::where('user_id', $userId)
            ->orderByRaw('end_year IS NULL DESC')
            ->orderByDesc('end_year')->get();
    }

    public function createEmployment(array $data, int $userId): Employment
    {
        $employmentExists = $this->checkEmploymentExists($data, $userId);

        abort_if($employmentExists, Response::HTTP_CONFLICT, 'This employment history already exists.');

        $employment = Employment::create([
            'company_name' => $data['company_name'],
            'state' => $data['state'],
            'country' => $data['country'],
            'job_title' => $data['job_title'],
            'start_month' => $data['start_month'],
            'start_year' => $data['start_year'],
            'end_month' => $data['end_month'] ?? null,
            'end_year' => $data['end_year'] ?? null,
            'employment_status' => $data['employment_status'],
            'user_id' => $userId,
        ]);

        return $employment;
    }

    public function updateEmploymentById(int $id, array $data, int $userId): Employment
    {
        $employment = Employment::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        abort_if(!$employment, Response::HTTP_NOT_FOUND, 'Employment record not found.');

        $employmentExists = $this->checkEmploymentExists($data, $userId, $id);

        abort_if($employmentExists, Response::HTTP_CONFLICT, 'This employment history already exists.');

        $employment->update([
            'company_name' => $data['company_name'],
            'state' => $data['state'],
            'country' => $data['country'],
            'job_title' => $data['job_title'],
            'start_month' => $data['start_month'],
            'start_year' => $data['start_year'],
            'end_month' => $data['end_month'] ?? null,
            'end_year' => $data['end_year'] ?? null,
            'employment_status' => $data['employment_status'],
        ]);

        return $employment;
    }

    public function deleteEmploymentById(int $id, int $userId): void
    {
        $employment = Employment::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        abort_if(!$employment, Response::HTTP_NOT_FOUND, 'Employment record not found.');

        $employment->delete();
    }
}
