<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Exception;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {
    }

    public function showAuthForm()
    {
        return view('auth');
    }

    public function login(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);

            $this->authService->login($validated['email'], $validated['password']);

            return view('welcome');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|confirmed',
                'name' => 'required|string|max:255',
                'phone_no' => 'required|string|max:20',
                'ic_no' => 'required|string|max:20',
            ]);

            $this->authService->register($validated);

            return view('welcome');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }
}
