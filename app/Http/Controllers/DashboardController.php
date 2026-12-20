<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private readonly DashboardService $dashboardService;

    public function __construct(
    ) {
        $this->dashboardService = new DashboardService(auth()->id());
    }

    public function index(): View
    {
        $totalAlumni = $this->dashboardService->getTotalAlumni();
        $totalInstitutions = $this->dashboardService->getTotalInstitutions();
        $employmentRate = $this->dashboardService->getEmploymentRate();
        $alumniProfile = $this->dashboardService->getProfilesToUpdate();
        return view('dashboard', compact('totalAlumni', 'totalInstitutions', 'employmentRate', 'alumniProfile'));
    }
}
