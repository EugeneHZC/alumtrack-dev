<?php

namespace Database\Factories;

use App\Constants\AppConstants;
use App\Models\AlumniConnect;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AlumniConnect>
 */
class AlumniConnectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userIds = User::inRandomOrder()->limit(2)->pluck('id');

        return [
            'requester_id' => $userIds[0],
            'recipient_id' => $userIds[1],
            'connect_status' => fake()->randomElement(array_values(AppConstants::CONNECT_STATUS)),
        ];
    }
}
