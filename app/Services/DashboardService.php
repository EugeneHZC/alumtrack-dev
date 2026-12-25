<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Employment;
use App\Models\Institution;
use App\Models\User;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class DashboardService
{
    public function __construct(
        private int $userId
    ) {
    }

    private function getInstitutionIds(string $role): array
    {
        $user = User::find($this->userId) ?? throw new Exception('User not found with given ID.', Response::HTTP_NOT_FOUND);

        $institutionIds = $user->institutionRoles()
            ->where('name', $role)
            ->pluck('institution_roles.institution_id')
            ->toArray();

        return $institutionIds;
    }

    public function verifyInstitutionAccess(int $institutionId): void
    {
        $isUserAdmin = User::whereHas('institutionRoles', function ($query) use ($institutionId) {
            $query->where('institution_roles.user_id', $this->userId)
                ->where('institution_roles.institution_id', $institutionId)
                ->where('name', AppConstants::ROLES['ADMIN']);
        })->exists();

        if (!$isUserAdmin) {
            throw new Exception('Unauthorized access.', Response::HTTP_FORBIDDEN);
        }
    }

    public function getTotalAlumni(?int $institutionId = null): int
    {
        if ($institutionId) {
            $this->verifyInstitutionAccess($institutionId);
        }

        $institutionIds = $institutionId ? [$institutionId] : $this->getInstitutionIds(AppConstants::ROLES['ADMIN']);

        return User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', AppConstants::ROLES['ALUMNI'])
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })->count();
    }

    public function getEmploymentRate(?int $institutionId = null): float
    {
        if ($institutionId) {
            $this->verifyInstitutionAccess($institutionId);
        }

        $institutionIds = $institutionId ? [$institutionId] : $this->getInstitutionIds(AppConstants::ROLES['ADMIN']);

        $totalEmployments = User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', AppConstants::ROLES['ALUMNI'])
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })
            ->whereHas('employments', function ($query) {
                $query->whereNull('employments.end_year');
            })
            ->count();

        $totalAlumni = User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', AppConstants::ROLES['ALUMNI'])
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })->count();

        if ($totalAlumni == 0) {
            return 0;
        }

        return ($totalEmployments / $totalAlumni) * 100;
    }

    public function getInstitutionsByRoles(string $role): Collection
    {
        $institutionIds = $this->getInstitutionIds($role);

        return Institution::whereIn('id', $institutionIds)->get();
    }

    public function getAlumniCountByEmploymentStatus(string $status, array $institutionIds): int
    {
        $latestActiveEmploymentId = Employment::selectRaw('MAX(id)')
            ->whereNull('end_year')
            ->groupBy('user_id');

        return User::whereHas('employments', function ($query) use ($latestActiveEmploymentId, $status) {
            $query->whereIn('id', $latestActiveEmploymentId)
                ->where('employment_status', $status);
        })
            ->whereHas('institutionRoles', function ($query) use ($institutionIds) {
                $query->where('name', AppConstants::ROLES['ALUMNI'])
                    ->whereIn('institution_roles.institution_id', $institutionIds);
            })
            ->count();
    }

    public function getAlumniEmployments(?int $institutionId = null): array
    {
        if ($institutionId) {
            $this->verifyInstitutionAccess($institutionId);
        }

        $institutionIds = $institutionId ? [$institutionId] : $this->getInstitutionIds(AppConstants::ROLES['ADMIN']);

        return User::with('employments')
            ->whereHas('institutionRoles', function ($query) use ($institutionIds) {
                $query->whereIn('institution_roles.institution_id', $institutionIds)
                    ->where('name', AppConstants::ROLES['ALUMNI']);
            })
            ->get()
            ->pluck('employments')
            ->toArray();
    }

    public function getAlumniEducation(?int $institutionId = null): array
    {
        if ($institutionId) {
            $this->verifyInstitutionAccess($institutionId);
        }

        $institutionIds = $institutionId ? [$institutionId] : $this->getInstitutionIds(AppConstants::ROLES['ADMIN']);

        return User::with('education')
            ->whereHas('institutionRoles', function ($query) use ($institutionIds) {
                $query->whereIn('institution_roles.institution_id', $institutionIds);
            })
            ->get()
            ->pluck('education')
            ->toArray();
    }

    public function generateReport(array $data): string
    {
        return Http::withHeaders(['x-goog-api-key' => config('services.gemini.key')])
            ->timeout(60)
            ->retry(3, 2000)
            ->post(config('services.gemini.url'), [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => "You are writing a report for the administrators of an alumni tracking system.
                                            Using only the JSON data below, write a concise report with these sections:
                                            1. Employment summary: employment rate and status breakdown
                                            2. Graduate outcomes by graduation year
                                            3. Comparison by programme or faculty
                                            4. Career fields: top industries, job titles and employers
                                            5. Time to first job
                                            6. Alumni locations by state or country
                                            7. Key insights: up to 4, each stating the finding, the figures behind it and why it matters. Consider gaps between programmes, changes across years, fit between programme and job, reliance on one industry or employer, and missing data. Do not claim causes the data does not show.
                                            8. Recommendations: up to 3 actions, each linked to an insight

                                            Rules:
                                            - Do not invent or estimate any figures.
                                            - Skip a section if there is no data for it.
                                            - Only mention a trend if the data covers at least two years.
                                            - Keep it under 400 words.
                                            - Do not put any special characters (e.g. ** to bold text or ### to put headings) as the report will not be presented in Markdown form

                                            Data:\n" . json_encode($data)
                            ]
                        ]
                    ]
                ]
            ])
            ->throw()
            ->json('candidates.0.content.parts.0.text');
    }
}
