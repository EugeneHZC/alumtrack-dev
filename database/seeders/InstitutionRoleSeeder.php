<?php

namespace Database\Seeders;

use App\Models\InstitutionRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InstitutionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        InstitutionRole::factory()->count(10)->create();
    }
}
