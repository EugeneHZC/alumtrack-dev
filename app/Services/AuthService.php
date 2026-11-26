<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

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
}
