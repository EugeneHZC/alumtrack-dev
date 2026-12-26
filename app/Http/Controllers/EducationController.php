<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Services\EducationService;
use App\Services\InstitutionService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function __construct(
        private readonly EducationService $educationService,
        private readonly InstitutionService $institutionService
    ) {
    }

    private function validateMonthYear(?int $startMonth, ?int $endMonth, int $startYear, int $endYear): bool
    {
        if ($startYear !== $endYear) {
            return $startYear < $endYear;
        }

        return !$startMonth || !$endMonth || $startMonth <= $endMonth;
    }

    public function index(): View
    {
        $educationHistory = $this->educationService->getEducationByUserId(auth()->id());
        $degree = AppConstants::DEGREE;
        $institutions = $this->institutionService->getAllInstitutions();

        return view('education_history', compact('educationHistory', 'degree', 'institutions'));
    }

    public function educationVerificationIndex()
    {
        $institutions = $this->institutionService->getInstitutionsByUser(auth()->id());
        $education = $this->educationService->getEducationForStaff(auth()->id());
        return view('education_verification', compact('institutions', 'education'));
    }

    public function addEducation(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'degree' => 'required|string|max:255|in:' . implode(',', array_values(AppConstants::DEGREE)),
                'start_month' => 'nullable|int|min:1|max:12',
                'end_month' => 'nullable|int|min:1|max:12',
                'start_year' => 'required|int|min:1900|max:' . date('Y'),
                'end_year' => 'required|int|min:1900|max:' . date('Y'),
                'programme' => 'required|int|exists:programmes,id',
                'cgpa' => 'required|numeric|between:0,4'
            ]);

            if (!$this->validateMonthYear($validatedData['start_month'] ??, $validatedData['end_month'] ??, $validatedData['start_year'], $validatedData['end_year'])) {
                return redirect()->back()->withInput()->withErrors(['error' => 'End month year must be after start month year.']);
            }

            $this->educationService->createEducation([
                'degree' => $validatedData['degree'],
                'start_month' => $validatedData['start_month'] ?? null,
                'end_month' => $validatedData['end_month'] ?? null,
                'start_year' => $validatedData['start_year'],
                'end_year' => $validatedData['end_year'],
                'cgpa' => $validatedData['cgpa'],
                'verification_status' => AppConstants::VERIFICATION_STATUS['PENDING'],
                'programme_id' => $validatedData['programme'],
                'user_id' => auth()->id()
            ], auth()->id());

            return redirect()->back()->with('success', 'Education history added successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateEducation(Request $request, int $id): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'degree' => 'required|string|max:255|in:' . implode(',', array_values(AppConstants::DEGREE)),
                'start_month' => 'nullable|int|min:1|max:12',
                'end_month' => 'nullable|int|min:1|max:12',
                'start_year' => 'required|int|min:1900|max:' . date('Y'),
                'end_year' => 'required|int|min:1900|max:' . date('Y'),
                'programme' => 'required|int|exists:programmes,id',
                'cgpa' => 'required|numeric|between:0,4'
            ]);

            if (!$this->validateMonthYear($validatedData['start_month'] ??, $validatedData['end_month'] ??, $validatedData['start_year'], $validatedData['end_year'])) {
                return redirect()->back()->withInput()->withErrors(['error' => 'End month year must be after start month year.']);
            }

            $this->educationService->updateEducation([
                'degree' => $validatedData['degree'],
                'start_month' => $validatedData['start_month'] ?? null,
                'end_month' => $validatedData['end_month'] ?? null,
                'start_year' => $validatedData['start_year'],
                'end_year' => $validatedData['end_year'],
                'cgpa' => $validatedData['cgpa'],
                'programme_id' => $validatedData['programme'],
            ], $id, auth()->id());

            return redirect()->back()->with('success', 'Education history updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function deleteEducation(int $id): RedirectResponse
    {
        try {
            $this->educationService->deleteEducation($id, auth()->id());

            return redirect()->back()->with('success', 'Education history deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function approveEducation(int $id): RedirectResponse
    {
        try {
            $this->educationService->verifyEducation($id, auth()->id(), AppConstants::VERIFICATION_STATUS['VERIFIED']);

            return redirect()->back()->with('success', 'Education record verified successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function rejectEducation(int $id): RedirectResponse
    {
        try {
            $this->educationService->verifyEducation($id, auth()->id(), AppConstants::VERIFICATION_STATUS['REJECTED']);

            return redirect()->back()->with('success', 'Education record rejected successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
