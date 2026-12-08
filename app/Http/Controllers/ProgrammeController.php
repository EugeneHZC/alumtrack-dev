<?php

namespace App\Http\Controllers;

use App\Services\ProgrammeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    public function __construct(
        private readonly ProgrammeService $programmeService
    ) {
    }

    public function getAllProgrammes(Request $request): JsonResponse
    {
        $institutionId = $request->input('institution_id');
        return response()->json(['programmes' => $this->programmeService->getProgrammesByInstitutionId($institutionId)]);
    }
}
