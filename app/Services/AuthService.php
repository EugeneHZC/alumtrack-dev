<?php

namespace App\Services;

use App\Mail\ForgotPasswordEmail;
use App\Models\User;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Random\Randomizer;

class AuthService
{
    public function login(string $email, string $password): User
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw new Exception('User not found with the provided email.', Response::HTTP_NOT_FOUND);
        }

        $isPasswordCorrect = password_verify($password, $user->password);

        if (!$isPasswordCorrect) {
            throw new Exception('Invalid credentials.', Response::HTTP_UNAUTHORIZED);
        }

        Auth::login($user);

        return $user;
    }

    public function register(array $data): User
    {
        $existingUser = User::where('email', $data['email'])->first();

        if ($existingUser) {
            throw new Exception('User already exists with the provided email.', Response::HTTP_CONFLICT);
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $hashedPassword,
            'phone_no' => $data['phone_no'],
            'ic_no' => str_replace('-', '', $data['ic_no']),
        ]);

        Auth::login($user);

        return $user;
    }

    public function forgotPassword(string $email): void
    {
        $existingUser = User::where('email', $email)->exists();

        if (!$existingUser) {
            throw new Exception('User not found with given email.', Response::HTTP_NOT_FOUND);
        }

        $code = (string) random_int(100000, 999999);

        Mail::to($email)->send(new ForgotPasswordEmail($code));

        Cache::put('reset_password_' . $email, $code, now()->addMinutes(2));
    }

    public function verifyCode(string $email, string $code): ?string
    {
        $key = 'reset_password_' . $email;
        $correctCode = Cache::get($key);

        if (!$correctCode || $correctCode != $code) {
            return null;
        }

        Cache::forget($key);
        return Str::random(40);
    }

    public function resetPassword(string $email, string $password)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw new Exception('User not found with given email.', Response::HTTP_NOT_FOUND);
        }

        $user->update([
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        return $user->refresh();
    }
}
