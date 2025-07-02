<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userDoctor = User::where('email', 'testDoctor@example.com')->first();
        if ($userDoctor) {
            Doctor::create([
                'user_id' => $userDoctor->id,
                'license_number' => 'AAAAAAAAA888999',
                'profile_picture_url' => 'https://profile_picture.com',
                'description' => 'Soy un doctor'
            ]);
        }
    }
}
