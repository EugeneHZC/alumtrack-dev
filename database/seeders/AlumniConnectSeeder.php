<?php

namespace Database\Seeders;

use App\Models\AlumniConnect;
use Illuminate\Database\Seeder;

class AlumniConnectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AlumniConnect::factory()->count(10)->create();
    }
}
