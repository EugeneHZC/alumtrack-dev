<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Education::factory()->count(10)->create();
    }
}

