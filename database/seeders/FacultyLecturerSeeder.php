<?php

namespace Database\Seeders;

use App\Constants\AppConstants;
use App\Models\Faculty;
use App\Models\FacultyLecturer;
use App\Models\InstitutionRole;
use App\Models\Role;
use Illuminate\Database\Seeder;

class FacultyLecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FacultyLecturer::factory()->count(10)->create();
    }
}
