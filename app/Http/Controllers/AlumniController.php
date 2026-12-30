<?php

namespace App\Http\Controllers;

use App\Services\AlumniService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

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

    public function connectRequestsIndex(): View
    {
        $alumni = $this->alumniService->getReceivedConnects(auth()->id());
        return view('connect_requests', compact('alumni'));
    }

    public function searchAlumni(Request $request): JsonResponse
    {
        try {
            $alumni = $request->boolean('connect_requests') ?
                $this->alumniService->getAllAlumni($request->query('q')) :
                $this->alumniService->getReceivedConnects(auth()->id(), $request->query('q'));

            $html = '';
            foreach ($alumni as $alumnus) {
                $html .= view('components.alumni-profile-card', ['alumnus' => $alumnus])->render();
            }

            return response()->json(['html' => $html, 'pagination_links' => $alumni->links()->toHtml()]);
        } catch (HttpException $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode());
        }
    }

    public function connect(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'recipient_id' => 'required|integer|exists:users,id',
            ]);

            $result = $this->alumniService->connect(auth()->id(), $validatedData['recipient_id']);

            return response()->json(['result' => $result]);
        } catch (HttpException $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode());
        }
    }

    public function accept(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'requester_id' => 'required|integer|exists:users,id',
            ]);

            $this->alumniService->accept($validatedData['requester_id'], auth()->id());

            return response()->json(['success' => 'Request accepted.']);
        } catch (HttpException $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode());
        }
    }

    public function reject(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'requester_id' => 'required|integer|exists:users,id',
            ]);

            $this->alumniService->reject($validatedData['requester_id'], auth()->id());

            return response()->json(['success' => 'Request rejected.']);
        } catch (HttpException $e) {
            return response()->json(['error' => $e->getMessage()], $e->getCode());
        }
    }
}
