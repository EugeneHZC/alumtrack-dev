<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Response;

class ProfileService
{
    public function getProfileByUserId(int $userId): User
    {
        return User::with([
            'education' => function ($query) {
                $query->with('programme.faculty.institution')
                    ->orderByDesc('end_year');
            },
            'employments' => function ($query) {
                $query->orderByRaw('end_year IS NULL DESC')
                    ->orderByDesc('end_year');
            },
        ])->findOrFail($userId);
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

        abort_if($userExists, Response::HTTP_CONFLICT, 'The email/phone number/IC number was already taken.');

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
