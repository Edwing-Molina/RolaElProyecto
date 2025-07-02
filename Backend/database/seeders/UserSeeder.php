<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
        
    }
}
