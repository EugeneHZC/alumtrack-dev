<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Models\Education;
use App\Services\EducationService;
use Exception;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function __construct(
        private readonly EducationService $educationService
    ) {
    }

    public function index()
    {
        $educationHistory = Education::where('user_id', auth()->id())->get();
        $degree = AppConstants::DEGREE;

        return view('education_history', compact('educationHistory', 'degree'));
    }

    public function addEducation(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'degree' => 'required|string|max:255|in:' . implode(',', array_values(AppConstants::DEGREE)),
                'start_month' => 'nullable|int|min:1|max:12',
                'end_month' => 'nullable|int|min:1|max:12',
                'start_year' => 'required|int|min:1900|max:' . date('Y'),
                'end_year' => 'required|int|min:1900|max:' . date('Y'),
                'cgpa' => 'required|numeric|between:0.00,4.00'
            ]);

            $this->educationService->createEducation([
                'degree' => $validatedData['degree'],
                'start_month' => $validatedData['start_month'] ?? null,
                'end_month' => $validatedData['end_month'] ?? null,
                'start_year' => $validatedData['start_year'],
                'end_year' => $validatedData['end_year'],
                'cgpa' => $validatedData['cgpa'],
                'verification_status' => AppConstants::VERIFICATION_STATUS['PENDING'],
                'user_id' => auth()->id()
            ]);

            return redirect()->back()->with('success', 'Education history added successfully.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
