<?php

namespace App\Services;

use App\Models\Education;
use Exception;
use Illuminate\Http\Response;

class EducationService
{
    public function createEducation(array $data)
    {
        $educationExists = Education::where('institution', $data['institution'])
            ->where('degree', $data['degree'])
            ->where('start_month', $data['start_month'])
            ->where('start_year', $data['start_year'])
            ->where('end_month', $data['end_month'] ?? null)
            ->where('end_year', $data['end_year'] ?? null)
            ->where('programme_id', $data['programme_id'])
            ->where('user_id', auth()->id())
            ->exists();

        if ($educationExists) {
            throw new Exception('This education history already exists.', Response::HTTP_CONFLICT);
        }

        $education = Education::create($data);

        return $education;
    }
}
