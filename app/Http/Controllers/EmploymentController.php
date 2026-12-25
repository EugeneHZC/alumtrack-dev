<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Services\EmploymentService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmploymentController extends Controller
{
    public function __construct(
        private readonly EmploymentService $employmentService
    ) {
    }

    private function validateMonthYear(int $start, int $end): bool
    {
        return $start <= $end;
    }

    public function index(): View
    {
        $employments = $this->employmentService->getEmploymentByUserId(auth()->id());
        $employmentStatus = AppConstants::EMPLOYMENT_STATUS;
        return view('employment_journey', compact('employments', 'employmentStatus'));
    }

    public function addEmployment(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'company_name' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'country' => 'required|string|max:255',
                'job_title' => 'required|string|max:255',
                'start_month' => 'required|integer|min:1|max:12',
                'start_year' => 'required|integer|min:1900|max:' . date('Y'),
                'end_month' => 'nullable|integer|min:1|max:12',
                'end_year' => 'nullable|integer|min:1900|max:' . date('Y'),
                'employment_status' => 'required|string|in:' . implode(',', array_values(AppConstants::EMPLOYMENT_STATUS))
            ]);

            if (
                !$this->validateMonthYear($validatedData['start_year'], $validatedData['end_year']) ||
                !$this->validateMonthYear($validatedData['start_month'], $validatedData['end_month'])
            ) {
                return redirect()->back()->withErrors(['error' => 'End month/year must be after start month/year.']);
            }

            $this->employmentService->createEmployment([
                'company_name' => $validatedData['company_name'],
                'state' => $validatedData['state'],
                'country' => $validatedData['country'],
                'job_title' => $validatedData['job_title'],
                'start_month' => $validatedData['start_month'],
                'start_year' => $validatedData['start_year'],
                'end_month' => $validatedData['end_month'] ?? null,
                'end_year' => $validatedData['end_year'] ?? null,
                'employment_status' => $validatedData['employment_status'],
            ], auth()->id());

            return redirect()->back()->with('success', 'Employment history added successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateEmployment(Request $request, int $id): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'company_name' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'country' => 'required|string|max:255',
                'job_title' => 'required|string|max:255',
                'start_month' => 'required|integer|min:1|max:12',
                'start_year' => 'required|integer|min:1900|max:' . date('Y'),
                'end_month' => 'nullable|integer|min:1|max:12',
                'end_year' => 'nullable|integer|min:1900|max:' . date('Y'),
                'employment_status' => 'required|string|in:' . implode(',', array_values(AppConstants::EMPLOYMENT_STATUS))
            ]);

            if (
                !$this->validateMonthYear($validatedData['start_year'], $validatedData['end_year']) ||
                !$this->validateMonthYear($validatedData['start_month'], $validatedData['end_month'])
            ) {
                return redirect()->back()->withErrors(['error' => 'End month/year must be after start month/year.']);
            }

            $this->employmentService->updateEmploymentById($id, [
                'company_name' => $validatedData['company_name'],
                'state' => $validatedData['state'],
                'country' => $validatedData['country'],
                'job_title' => $validatedData['job_title'],
                'start_month' => $validatedData['start_month'],
                'start_year' => $validatedData['start_year'],
                'end_month' => $validatedData['end_month'] ?? null,
                'end_year' => $validatedData['end_year'] ?? null,
                'employment_status' => $validatedData['employment_status']
            ], auth()->id());

            return redirect()->back()->with('success', 'Employment history updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function deleteEmployment(int $id): RedirectResponse
    {
        try {
            $this->employmentService->deleteEmploymentById($id, auth()->id());

            return redirect()->back()->with('success', 'Employment record successfully deleted.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
