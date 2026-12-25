<?php

namespace Database\Factories;

use App\Constants\AppConstants;
use App\Models\Employment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employment>
 */
class EmploymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_name' => $this->faker->company(),
            'state' => $this->faker->word(),
            'country' => $this->faker->country(),
            'job_title' => $this->faker->jobTitle(),
            'start_month' => $this->faker->numberBetween(1, 12),
            'start_year' => $this->faker->numberBetween(2000, 2024),
            'end_month' => $this->faker->optional()->numberBetween(1, 12),
            'end_year' => $this->faker->optional()->numberBetween(2000, 2024),
            'employment_status' => $this->faker->randomElement(array_values(AppConstants::EMPLOYMENT_STATUS)),
            'user_id' => User::inRandomOrder()->first()->id
        ];
    }
}
