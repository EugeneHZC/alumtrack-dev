<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faculty::factory()->count(10)->create();
    }
}

