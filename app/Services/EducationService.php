<?php

namespace App\Services;

use App\Models\Education;
use Exception;
use Illuminate\Http\Response;

class EducationService
{
    private function checkEducationExists(array $data, int $userId): bool
    {
        return Education::where('degree', $data['degree'])
            ->where('start_month', $data['start_month'])
            ->where('start_year', $data['start_year'])
            ->where('end_month', $data['end_month'] ?? null)
            ->where('end_year', $data['end_year'] ?? null)
            ->where('programme_id', $data['programme_id'])
            ->where('user_id', $userId)
            ->exists();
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

        $educationExists = $this->checkEducationExists($data, $userId);

        if ($educationExists) {
            throw new Exception('This education history already exists.', Response::HTTP_CONFLICT);
        }

        $education->update($data);

        return $education;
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
}
