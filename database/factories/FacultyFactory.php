<?php

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\Institution;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Faculty>
 */
class FacultyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Faculty::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Faculty of ' . fake()->catchPhrase(),
            'code' => strtoupper(fake()->unique()->lexify('F???')),
            'phone_no' => fake()->unique()->numerify('06-#######'),
            'fax_no' => fake()->unique()->numerify('06-#######'),
            'institution_id' => Institution::inRandomOrder()->first()->id,
        ];
    }
}

