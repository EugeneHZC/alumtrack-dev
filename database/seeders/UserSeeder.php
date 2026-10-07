<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone_no' => '0123456789',
            'ic_no' => '000101-01-1234',
            'headline' => 'Software Engineer & Alumnus',
            'about' => 'Graduated from Universiti Teknikal Malaysia Melaka.',
        ]);

        User::factory()->count(20)->create();
    }
}

