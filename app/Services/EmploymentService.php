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
            ->where('company_email', $data['company_email'])
            ->where('address', $data['address'])
            ->where('start_month', $data['start_month'])
            ->where('start_year', $data['start_year'])
            ->where('end_month', $data['end_month'])
            ->where('end_year', $data['end_year'])
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists();
    }

    private function employmentAttributes(array $data): array
    {
        return [
            'company_name' => $data['company_name'],
            'company_email' => $data['company_email'],
            'company_phone' => $data['company_phone'],
            'job_title' => $data['job_title'],
            'department' => $data['department'],
            'address' => $data['address'],
            'contact_person_name' => $data['contact_person_name'],
            'contact_person_email' => $data['contact_person_email'],
            'contact_person_phone' => $data['contact_person_phone'],
            'job_description' => $data['job_description'],
            'sector' => $data['sector'],
            'employment_type' => $data['employment_type'],
            'start_month' => $data['start_month'],
            'start_year' => $data['start_year'],
            'end_month' => $data['end_month'] ?? null,
            'end_year' => $data['end_year'] ?? null,
        ];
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

        abort_if($employmentExists, Response::HTTP_CONFLICT, 'This employment record already exists.');

        $employment = Employment::create([
            ...$this->employmentAttributes($data),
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

        abort_if($employmentExists, Response::HTTP_CONFLICT, 'This employment record already exists.');

        $employment->update($this->employmentAttributes($data));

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
