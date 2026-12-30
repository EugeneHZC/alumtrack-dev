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
            'company_email' => $this->faker->companyEmail(),
            'company_phone' => $this->faker->phoneNumber(),
            'job_title' => $this->faker->jobTitle(),
            'department' => $this->faker->word(),
            'address' => $this->faker->address(),
            'contact_person_name' => $this->faker->name(),
            'contact_person_email' => $this->faker->email(),
            'contact_person_phone' => $this->faker->phoneNumber(),
            'job_description' => $this->faker->sentence(),
            'sector' => $this->faker->randomElement(array_values(AppConstants::SECTOR)),
            'employment_type' => $this->faker->randomElement(array_values(AppConstants::EMPLOYMENT_TYPE)),
            'start_month' => $this->faker->numberBetween(1, 12),
            'start_year' => $this->faker->numberBetween(2000, 2024),
            'end_month' => $this->faker->optional()->numberBetween(1, 12),
            'end_year' => $this->faker->optional()->numberBetween(2000, 2024),
            'user_id' => User::inRandomOrder()->first()->id
        ];
    }
}
