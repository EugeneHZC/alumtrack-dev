<?php

namespace Database\Factories;

use App\Constants\AppConstants;
use App\Models\Education;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Education>
 */
class EducationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Education::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = fake()->numberBetween(2015, 2022);
        $endYear = $startYear + fake()->numberBetween(3, 4);

        return [
            'degree' => fake()->randomElement(AppConstants::DEGREE),
            'start_month' => fake()->numberBetween(1, 12),
            'start_year' => $startYear,
            'end_month' => fake()->numberBetween(1, 12),
            'end_year' => $endYear,
            'verification_status' => fake()->randomElement(AppConstants::VERIFICATION_STATUS),
            'cgpa' => fake()->numberBetween(0.00, 4.00),
            'programme_id' => Programme::inRandomOrder()->first()->id,
            'user_id' => User::inRandomOrder()->first()->id,
        ];
    }
}

