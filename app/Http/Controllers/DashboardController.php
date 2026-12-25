<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Services\DashboardService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private readonly DashboardService $dashboardService;

    public function __construct(
    ) {
        $this->dashboardService = new DashboardService(auth()->id());
    }

    private function getStatistics(?int $institutionId = null): array
    {
        $totalAlumni = $this->dashboardService->getTotalAlumni($institutionId);
        $institutions = $this->dashboardService->getInstitutionsByRoles(AppConstants::ROLES['ADMIN']);
        $totalInstitutions = $institutions->count();
        $employmentRate = $this->dashboardService->getEmploymentRate($institutionId);
        $alumniEmployments = $this->dashboardService->getAlumniEmployments($institutionId);
        $alumniEducation = $this->dashboardService->getAlumniEducation($institutionId);
        $employmentStatusCount = [];

        $institutionIds = $institutionId ? [$institutionId] : $institutions->pluck('id')->toArray();

        foreach (array_values(AppConstants::EMPLOYMENT_STATUS) as $status) {
            $alumniCount = $this->dashboardService->getAlumniCountByEmploymentStatus($status, $institutionIds);
            $employmentStatusCount[$status] = $alumniCount;
        }

        return [
            'totalAlumni' => $totalAlumni,
            'totalInstitutions' => $totalInstitutions,
            'employmentRate' => $employmentRate,
            'alumniEmployments' => $alumniEmployments,
            'alumniEducation' => $alumniEducation,
            'employmentStatusCount' => $employmentStatusCount,
            'institutions' => $institutions
        ];
    }

    public function index(): View
    {
        return view('dashboard', $this->getStatistics());
    }

    public function fetchStatisticsReturnJson(Request $request)
    {
        try {
            $institutionId = $request->query('institution_id');

            $data = $this->getStatistics($institutionId);

            return response()->json(['data' => $data]);
        } catch (Exception $e) {
            report($e);
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function generateReport(Request $request): JsonResponse
    {
        $stats = $this->getStatistics($request->input('institution_id'));

        $data = [
            'totalAlumni' => $stats['totalAlumni'],
            'employmentRate' => $stats['employmentRate'],
            'employmentStatusCount' => $stats['employmentStatusCount'],
            'alumniEmployments' => $stats['alumniEmployments'],
            'alumniEducation' => $stats['alumniEducation']
        ];

        $text = $this->dashboardService->generateReport($data);

        return response()->json(['report' => $text]);
    }
}
