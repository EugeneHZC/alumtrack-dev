<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Services\InstitutionService;
use App\Services\LecturerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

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
        $institutionIds = $institutions->pluck('id')->all();
        $faculties = Faculty::whereIn('institution_id', $institutionIds)->get();
        $lecturers = $this->lecturerService->getAllLecturersByInstitutionIds($institutionIds, auth()->id());

        return view('lecturers', compact('institutions', 'faculties', 'lecturers'));
    }

    public function getLecturersByInstitutionId(int $id): JsonResponse
    {
        $lecturers = $this->lecturerService->getAllLecturersByInstitutionId($id, auth()->id());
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
                'institution_id' => 'required|int|exists:institutions,id',
                'faculty_id' => 'required|integer|exists:faculties,id',
            ]);

            $this->lecturerService->createLecturer($validatedData, $validatedData['institution_id'], auth()->id());

            return redirect()->back()->with(['success' => 'Lecturer added successfully to this institution.']);
        } catch (HttpException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }

    public function removeLecturer(int $id, int $institutionId): RedirectResponse
    {
        try {
            $this->lecturerService->removeLecturerFromInstitution($id, $institutionId, auth()->id());

            return redirect()->back()->with(['success' => 'Lecturer removed successfully to this institution.']);
        } catch (HttpException $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
}
