<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {
    }

    private function redirectByRole(): RedirectResponse
    {
        return match (Auth::user()->role) {
            'admin', 'lecturer' => redirect()->route('dashboard'),
            'alumni' => redirect()->route('dashboard'),
            default => redirect()->route('auth.form'),
        };
    }

    public function showAuthForm()
    {
        return view('auth');
    }

    public function login(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);

            $this->authService->login($validated['email'], $validated['password']);

            return $this->redirectByRole();
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function register(Request $request): RedirectResponse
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

            return $this->redirectByRole();
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.form');
    }
}
