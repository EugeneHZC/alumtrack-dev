<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Employment;
use App\Models\Institution;
use App\Models\InstitutionRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class DashboardService
{
    private array $institutionIds;
    // private int $roleId;

    public function __construct(
        private readonly int $userId,
        private readonly string $role
    ) {
        // $this->roleId = Role::where('name', $role)->first()->id;
        $this->institutionIds = $this->getInstitutionIdsByRole($role);
    }

    private function resolveInstitutionIdsArray(?int $institutionId = null): array
    {
        if (!$institutionId) {
            return $this->institutionIds;
        }

        $this->verifyInstitutionAccess($institutionId);
        return [$institutionId];
    }

    private function getInstitutionIdsByRole(string $role): array
    {
        $roleId = Role::where('name', $role)->first()->id;

        $institutionIds = InstitutionRole::where('user_id', $this->userId)
            ->where('role_id', $roleId)
            ->pluck('institution_id')
            ->toArray();

        return $institutionIds;
    }

    private function verifyInstitutionAccess(int $institutionId): void
    {
        $isUserAuthorized = in_array($institutionId, $this->institutionIds);

        abort_if(!$isUserAuthorized, Response::HTTP_FORBIDDEN, 'Unauthorized access.');
    }

    public function getInstitutionsByRoles(string $role): Collection
    {
        $institutionIds = $this->getInstitutionIdsByRole($role);

        return Institution::whereIn('id', $institutionIds)->get();
    }

    public function getTotalAlumni(?int $institutionId = null): int
    {
        $institutionIds = $this->resolveInstitutionIdsArray($institutionId);

        return User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', AppConstants::ROLES['ALUMNI'])
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })->count();
    }

    private function alumni(?int $institutionId = null)
    {
        $institutionIds = $this->resolveInstitutionIdsArray($institutionId);

        return User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', AppConstants::ROLES['ALUMNI'])
                ->whereIn('institution_roles.institution_id', $institutionIds);
        });
    }

    public function getEmploymentRate(?int $institutionId = null): float
    {
        $institutionIds = $this->resolveInstitutionIdsArray($institutionId);

        $totalEmployments = User::whereHas('institutionRoles', function ($query) use ($institutionIds) {
            $query->where('name', AppConstants::ROLES['ALUMNI'])
                ->whereIn('institution_roles.institution_id', $institutionIds);
        })
            ->whereHas('employments', function ($query) {
                $query->whereNull('employments.end_year');
            })
            ->count();

        $totalAlumni = $this->alumni($institutionId)->count();

        if ($totalAlumni == 0) {
            return 0;
        }

        return ($totalEmployments / $totalAlumni) * 100;
    }

    public function getAlumniCountByEmploymentType(): Collection
    {
        $alumni = $this->alumni()
            ->with('latestEmployment')
            ->get();

        $counts = $alumni->pluck('latestEmployment')->filter()->countBy('employment_type');

        return $counts->put('Unemployed', $alumni->count() - $counts->sum());
    }

    public function getAlumniEmployments(?int $institutionId = null): array
    {
        return $this->alumni($institutionId)
            ->with('employments')
            ->get()
            ->pluck('employments')
            ->toArray();
    }

    public function getAlumniEducation(?int $institutionId = null): array
    {
        $institutionIds = $this->resolveInstitutionIdsArray($institutionId);

        return $this->alumni($institutionId)
            ->with('education')
            ->get()
            ->pluck('education')
            ->toArray();
    }

    private function getTopFields(Collection $jobs, string $field)
    {
        return $jobs->countBy($field)->sortDesc()->take(5);
    }

    public function generateReport(?int $institutionId = null): string
    {
        $institutionIds = $this->resolveInstitutionIdsArray($institutionId);

        $alumni = $this->alumni($institutionId)
            ->with('latestEmployment')
            ->get();

        $activeEmployment = $alumni->pluck('latestEmployment')->filter();

        $data = [
            'total_alumni' => $alumni->count(),
            'with_active_employment' => $activeEmployment->count(),
            'without_active_employment_record' => $alumni->count() - $activeEmployment->count(),
            'type_breakdown' => $activeEmployment->countBy('employment_type'),
            'top_job_titles' => $this->getTopFields($activeEmployment, 'job_title'),
            'top_employers' => $this->getTopFields($activeEmployment, 'company_name'),
            'top_sectors' => $this->getTopFields($activeEmployment, 'sector'),
            'top_addresses' => $this->getTopFields(
                $activeEmployment->filter(fn (Employment $employment) => filled($employment->address)),
                'address'
            ),
        ];

        $text = Http::withHeaders(['x-goog-api-key' => config('services.gemini.key')])
            ->timeout(60)
            ->retry(3, 2000)
            ->post(config('services.gemini.url'), [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => "You are writing a report for the administrators of an alumni tracking system.
                                            Using only the JSON data below, write a concise report with these sections:
                                            1. Employment summary: employment rate and employment type breakdown
                                            2. Graduate outcomes by graduation year
                                            3. Comparison by programme or faculty
                                            4. Career fields: top industries, job titles and employers
                                            5. Time to first job
                                            6. Alumni locations by work address
                                            7. Key insights: up to 4, each stating the finding, the figures behind it and why it matters. Consider gaps between programmes, changes across years, fit between programme and job, reliance on one industry or employer, and missing data. Do not claim causes the data does not show.
                                            8. Recommendations: up to 3 actions, each linked to an insight

                                            Rules:
                                            - Do not invent or estimate any figures.
                                            - Skip a section if there is no data for it (write the title of that section with a no data message as its body).
                                            - Only mention a trend if the data covers at least two years.
                                            - Keep it under 400 words.
                                            - Do not put any special characters (e.g. ** to bold text or ### to put headings) as the report will not be presented in Markdown form

                                            Data:\n" . json_encode($data)
                            ]
                        ]
                    ]
                ]
            ])
            ->json('candidates.0.content.parts.0.text');

        abort_if(!$text, Response::HTTP_BAD_GATEWAY, 'Report generation failed.');

        return $text;
    }
}
