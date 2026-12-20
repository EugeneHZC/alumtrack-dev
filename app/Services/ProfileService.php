<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Http\Response;

class ProfileService
{
    public function getProfileByUserId(int $userId): User
    {
        return User::find($userId);
    }

    public function updateProfile(array $data, int $userId): User
    {
        $user = User::find($userId);

        $userExists = User::where(function ($query) use ($data) {
            $query->where('email', $data['email'])
                ->orWhere('phone_no', $data['phone_no'])
                ->orWhere('ic_no', $data['ic_no']);
        })
            ->where('id', '!=', $userId)
            ->exists();

        if ($userExists) {
            throw new Exception('The email/phone number/IC number was already taken.', Response::HTTP_CONFLICT);
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_no' => $data['phone_no'],
            'ic_no' => $data['ic_no'],
            'about' => $data['about'],
            'headline' => $data['headline'],
        ]);

        return $user->refresh();
    }
}
