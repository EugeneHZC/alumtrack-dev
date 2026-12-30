<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            InstitutionSeeder::class,
            FacultySeeder::class,
            ProgrammeSeeder::class,
            UserSeeder::class,
            UserRoleSeeder::class,
            EducationSeeder::class,
            EmploymentSeeder::class,
            InstitutionRoleSeeder::class,
            FacultyLecturerSeeder::class,
            AlumniConnectSeeder::class,
        ]);
    }
}
