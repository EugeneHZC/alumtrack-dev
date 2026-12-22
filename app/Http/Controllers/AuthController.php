<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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

    public function showAuthForm(): View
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

    public function forgotPasswordForm(): View
    {
        return view('forgot-password');
    }

    // used to send verification code
    public function forgotPassword(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'email' => 'required|email|max:255',
            ]);

            $this->authService->forgotPassword($validatedData['email']);

        } catch (Exception $e) {
            report($e);
        }

        return response()->json(['status' => 'success', 'statusCode' => Response::HTTP_OK]);
    }

    // used to verify the code sent
    public function verifyCode(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'email' => 'required|email|max:255|exists:users,email',
                'code' => 'required|string|min:6|max:6',
            ]);

            $isVerified = $this->authService->verifyCode($validatedData['email'], $validatedData['code']);

            if ($isVerified) {
                session(['email' => $validatedData['email']]);
            }

            return response()->json(['isVerified' => $isVerified]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // used to reset the password of the user
    public function resetPassword(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'password' => 'required|string|max:255|confirmed'
            ]);

            $email = session('email');

            if (!$email) {
                throw new Exception('Verification expired.', Response::HTTP_NOT_FOUND);
            }

            $this->authService->resetPassword($email, $validatedData['password']);
            session()->forget('email');
            return redirect()->route('auth.form')->with(['success' => 'Password reset successfully.']);
        } catch (Exception $e) {
            if (session('email')) {
                return redirect()->back()->withInput(['isVerified' => true])->withErrors($e->getMessage());
            }

            return redirect()->back()->withInput(['isVerified' => false])->withErrors($e->getMessage());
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
