<?php

namespace App\Services;

use App\Mail\ForgotPasswordEmail;
use App\Models\User;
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

        abort_if(!$user, Response::HTTP_NOT_FOUND, 'User not found with the provided email.');

        $isPasswordCorrect = password_verify($password, $user->password);

        abort_if(!$isPasswordCorrect, Response::HTTP_UNAUTHORIZED, 'Invalid credentials.');

        Auth::login($user);

        return $user;
    }

    public function register(array $data): User
    {
        $existingUser = User::where('email', $data['email'])->first();

        abort_if(isset($existingUser), Response::HTTP_CONFLICT, 'User already exists with the provided email.');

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

        abort_if(!$existingUser, Response::HTTP_NOT_FOUND, 'User not found with given email.');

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

        abort_if(!$user, Response::HTTP_NOT_FOUND, 'User not found with given email.');

        $user->update([
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        return $user->refresh();
    }
}
