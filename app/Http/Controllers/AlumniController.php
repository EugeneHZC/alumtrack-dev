<?php

namespace App\Http\Controllers;

use App\Services\AlumniService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function __construct(
        private readonly AlumniService $alumniService
    ) {
    }

    public function index(): View
    {
        $alumni = $this->alumniService->getAllAlumni();
        return view('alumni_directory', compact('alumni'));
    }

    public function searchAlumni(Request $request): JsonResponse
    {
        try {
            $alumni = $this->alumniService->getAllAlumni($request->query('q'));

            $html = '';
            foreach ($alumni as $alumnus) {
                $html .= view('components.alumni-profile-card', ['alumnus' => $alumnus])->render();
            }

            return response()->json(['html' => $html, 'pagination_links' => $alumni->links()->toHtml()]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode());
        }
    }
}
