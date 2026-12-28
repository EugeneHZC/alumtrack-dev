<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Services\InstitutionService;
use App\Services\ProgrammeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ProgrammeController extends Controller
{
    public function __construct(
        private readonly ProgrammeService $programmeService,
        private readonly InstitutionService $institutionService
    ) {
    }

    public function index(): View
    {
        $institutions = $this->institutionService->getInstitutionsByUser(auth()->id());
        $institutionIds = $institutions->pluck('id')->all();
        $faculties = Faculty::whereIn('institution_id', $institutionIds)->get();
        $programmes = $this->programmeService->getProgrammesByInstitutionIds($institutionIds, auth()->id());

        return view('programme', compact('institutions', 'faculties', 'programmes'));
    }

    public function getAllProgrammes(Request $request): JsonResponse
    {
        $institutionId = $request->input('institution_id');
        return response()->json(['programmes' => $this->programmeService->getProgrammesByInstitutionId($institutionId, auth()->id())]);
    }

    public function addProgramme(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'institution_id' => 'required|integer|exists:institutions,id',
                'faculty_id' => 'required|integer|exists:faculties,id',
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
            ]);

            $this->programmeService->createProgramme($validatedData, auth()->id());

            return redirect()->back()->with('success', 'Programme added successfully.');
        } catch (HttpException $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateProgramme(Request $request, int $id): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'institution_id' => 'required|integer|exists:institutions,id',
                'faculty_id' => 'required|integer|exists:faculties,id',
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:255',
            ]);

            $this->programmeService->updateProgramme($validatedData, $id, auth()->id());

            return redirect()->back()->with('success', 'Programme updated successfully.');
        } catch (HttpException $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function deleteProgramme(int $id): RedirectResponse
    {
        try {
            $this->programmeService->deleteProgramme($id, auth()->id());

            return redirect()->back()->with('success', 'Programme deleted successfully.');
        } catch (HttpException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
