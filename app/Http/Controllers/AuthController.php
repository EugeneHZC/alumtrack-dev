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

            return response()->json(['status' => 'success', 'statusCode' => Response::HTTP_OK]);
        } catch (Exception $e) {
            report($e);
            return response()->json(['status' => 'failed', 'error' => $e->getMessage(), 'statusCode' => Response::HTTP_NOT_FOUND]);
        }

    }

    // used to verify the code sent
    public function verifyCode(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'email' => 'required|email|max:255|exists:users,email',
                'code' => 'required|string|min:6|max:6',
            ]);

            $token = $this->authService->verifyCode($validatedData['email'], $validatedData['code']);

            if ($token) {
                session([
                    'reset_password_' . $token => [
                        'email' => $validatedData['email'],
                        'expires_at' => now()->addMinutes(10)->timestamp,
                    ]
                ]);
            }

            return response()->json(['token' => $token]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // used to reset the password of the user
    public function resetPassword(Request $request): RedirectResponse
    {
        try {
            $validatedData = $request->validate([
                'password' => 'required|string|max:255|confirmed',
                'token' => 'required|string|max:40'
            ]);

            $session = session('reset_password_' . $validatedData['token']);

            if (!$session) {
                throw new Exception('Verification email not found in session.', Response::HTTP_NOT_FOUND);
            }

            if ($session['expires_at'] < now()->timestamp) {
                throw new Exception('Verification session expired.', Response::HTTP_FORBIDDEN);
            }

            $this->authService->resetPassword($session['email'], $validatedData['password']);
            session()->forget('reset_password_' . $validatedData['token']);

            return redirect()->route('auth.form')->with(['success' => 'Password reset successfully.']);
        } catch (Exception $e) {
            if (in_array($e->getCode(), [Response::HTTP_NOT_FOUND, Response::HTTP_FORBIDDEN])) {
                return redirect()->back()->withErrors($e->getMessage());
            }

            return redirect()->back()->withInput()->withErrors($e->getMessage());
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
