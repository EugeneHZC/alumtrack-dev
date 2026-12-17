<?php

namespace App\Http\Controllers;

use App\Services\InstitutionService;
use App\Services\LecturerService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LecturerController extends Controller
{
    public function __construct(
        private readonly LecturerService $lecturerService,
        private readonly InstitutionService $institutionService
    ) {
    }

    public function index(): View
    {
        $institutions = $this->institutionService->getInstitutionsByUser(auth()->id());
        return view('lecturers', compact('institutions'));
    }

    public function getLecturersByInstitutionId(int $id): JsonResponse
    {
        $lecturers = $this->lecturerService->getAllLecturersByInstitutionId($id);
        $html = '';

        foreach ($lecturers as $lecturer) {
            $html .= view('components.lecturer-row-record', ['lecturer' => $lecturer])->render();
        }

        return response()->json(['html' => $html]);
    }

    public function addLecturer(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|',
                'phone_no' => 'required|string|max:12|',
                'ic_no' => 'required|string|max:14|',
                'institution' => 'required|int|exists:institutions,id'
            ]);

            $this->lecturerService->createLecturer($validatedData, $validatedData['institution']);

            return redirect()->back()->with(['success' => 'Lecturer added successfully to this institution.']);
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }

    public function updateLecturer(Request $request, int $id): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone_no' => 'required|string|max:12',
                'ic_no' => 'required|string|max:14',
                'institution' => 'required|int|exists:institutions,id'
            ]);

            $this->lecturerService->updateLecturer($validatedData, $id, $validatedData['institution']);

            return redirect()->back()->with(['success' => 'Lecturer added successfully to this institution.']);
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }

    public function removeLecturer(int $id, int $institutionId): RedirectResponse
    {
        try {
            $this->lecturerService->removeLecturerFromInstitution($id, $institutionId);

            return redirect()->back()->with(['success' => 'Lecturer added successfully to this institution.']);
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
}
