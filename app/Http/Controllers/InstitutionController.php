<?php

namespace App\Http\Controllers;

use App\Services\InstitutionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class InstitutionController extends Controller
{
    public function __construct(
        private readonly InstitutionService $institutionService
    ) {
    }

    public function index(): View
    {
        $institutions = $this->institutionService->getInstitutionsByUser(auth()->id());
        return view('institutions', compact('institutions'));
    }

    public function addInstitution(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:institutions,email',
                'phone_no' => 'required|string|max:255|unique:institutions,phone_no',
                'fax_no' => 'required|string|max:255|unique:institutions,fax_no',
                'ssm_no' => 'required|string|max:255|unique:institutions,ssm_no',
            ]);

            $this->institutionService->createInstitution($validatedData, auth()->id());

            return redirect()->back()->with(['success' => 'Institution added successfully.']);
        } catch (HttpException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }

    public function updateInstitution(Request $request, int $id): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone_no' => 'required|string|max:255',
                'fax_no' => 'required|string|max:255',
                'ssm_no' => 'required|string|max:255',
                'status' => 'required|boolean',
            ]);

            $this->institutionService->updateInstitution($validatedData, $id, auth()->id());

            return redirect()->back()->with(['success' => 'Institution updated successfully.']);
        } catch (HttpException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }

    public function deleteInstitution(int $id): RedirectResponse
    {
        try {
            $this->institutionService->deleteInstitution($id, auth()->id());

            return redirect()->back()->with(['success' => 'Institution deleted successfully.']);
        } catch (HttpException $e) {
            return redirect()->back()->withInput()->withErrors($e->getMessage());
        }
    }
}
