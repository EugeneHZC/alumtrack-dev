<?php

namespace App\Services;

use App\Models\Programme;
use Illuminate\Support\Collection;

class ProgrammeService
{
    public function getProgrammesByInstitutionId(int $id): Collection
    {
        return Programme::withWhereHas('faculty', function ($query) use ($id) {
            $query->where('institution_id', $id);
        })->get();
    }
}
