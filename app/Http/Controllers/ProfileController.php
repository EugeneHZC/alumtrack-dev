<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService
    ) {
    }

    public function index(int $id): View
    {
        $profile = $this->profileService->getProfileByUserId($id ?? auth()->id());
        return view('profile', compact('profile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone_no' => 'required|string|min:11|max:12',
                'ic_no' => 'required|string|min:12|max:14',
                'about' => 'nullable|string',
                'headline' => 'nullable|string|max:255',
            ]);

            $this->profileService->updateProfile($validatedData, auth()->id());

            return redirect()->back()->with(['success' => 'Profile updated successfully.']);
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
}
