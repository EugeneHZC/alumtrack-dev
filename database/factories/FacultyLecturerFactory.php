<?php

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\FacultyLecturer;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacultyLecturer>
 */
class FacultyLecturerFactory extends Factory
{
    protected $model = FacultyLecturer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'faculty_id' => Faculty::inRandomOrder()->first()->id,
            'lecturer_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
