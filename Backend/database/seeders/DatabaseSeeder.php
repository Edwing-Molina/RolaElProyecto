<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $userPatient = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '9999999999',
            'password' => Hash::make('password'),
        ]);
        $userPatient->assignRole('patient');
        
        $userDoctor = User::factory()->create([
            'name' => 'Test User Doctor',
            'email' => 'testDoctor@example.com',
            'phone' => '9999999998',
            'password' => Hash::make('password'),
        ]);
        $userDoctor->assignRole('doctor');
        
        Doctor::create([
            'user_id' => $userDoctor->id,
        ]);

    }
}
