<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Models\Education;
use App\Models\Institution;
use App\Services\EducationService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function __construct(
        private readonly EducationService $educationService
    ) {
    }

    private function validateMonthYear(int $start, int $end): bool
    {
        return $start <= $end;
    }

    public function index()
    {
        $educationHistory = Education::where('user_id', auth()->id())
            ->orderByDesc('end_year')
            ->get();
        $degree = AppConstants::DEGREE;
        $institutions = Institution::all();

        return view('education_history', compact('educationHistory', 'degree', 'institutions'));
    }

    public function addEducation(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'institution' => 'required|int|exists:institutions,id',
                'degree' => 'required|string|max:255|in:' . implode(',', array_values(AppConstants::DEGREE)),
                'start_month' => 'nullable|int|min:1|max:12',
                'end_month' => 'nullable|int|min:1|max:12',
                'start_year' => 'required|int|min:1900|max:' . date('Y'),
                'end_year' => 'required|int|min:1900|max:' . date('Y'),
                'programme' => 'required|int|exists:programmes,id',
                'cgpa' => 'required|numeric|between:0.00,4.00'
            ]);

            if (
                !$this->validateMonthYear($validatedData['start_year'], $validatedData['end_year']) ||
                !$this->validateMonthYear($validatedData['start_month'], $validatedData['end_month'])
            ) {
                return redirect()->back()->withErrors(['error' => 'End month/year must be after start month/year.']);
            }

            $this->educationService->createEducation([
                'institution_id' => $validatedData['institution'],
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
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateEducation(Request $request, int $id): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'institution' => 'required|int|exists:institutions,id',
                'degree' => 'required|string|max:255|in:' . implode(',', array_values(AppConstants::DEGREE)),
                'start_month' => 'nullable|int|min:1|max:12',
                'end_month' => 'nullable|int|min:1|max:12',
                'start_year' => 'required|int|min:1900|max:' . date('Y'),
                'end_year' => 'required|int|min:1900|max:' . date('Y'),
                'programme' => 'required|int|exists:programmes,id',
                'cgpa' => 'required|numeric|between:0.00,4.00'
            ]);

            if (
                !$this->validateMonthYear($validatedData['start_year'], $validatedData['end_year']) ||
                !$this->validateMonthYear($validatedData['start_month'], $validatedData['end_month'])
            ) {
                return redirect()->back()->withErrors(['error' => 'End month/year must be after start month/year.']);
            }

            $this->educationService->updateEducation([
                'institution_id' => $validatedData['institution'],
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
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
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
}
