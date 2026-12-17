<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class AlumniService
{
    public function getAllAlumni(?string $search = null): Paginator
    {
        return User::whereHas('institutionRoles', function ($query) {
            $query->where('name', 'alumni');
        })
            ->with('employments', function ($query) {
                $query->orderByRaw('end_year IS NULL DESC')
                    ->orderByDesc('end_year')
                    ->limit(1);
            })
            ->when(isset($search), function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            })
            ->simplePaginate(30);
    }
}
