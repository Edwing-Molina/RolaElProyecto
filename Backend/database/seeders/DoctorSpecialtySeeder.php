<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSpecialtySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctor = Doctor::find(1); 
            $specialty = Specialty::where('name', 'Dermatologia')->first();

            if ($doctor && $specialty) {
                $doctor->specialties()->attach($specialty->id);
                $this->command->info("Asignada especialidad '{$specialty->name}' al doctor '{$doctor->user->name}'.");
            } else {
                $this->command->warn("No se pudo encontrar el doctor o la especialidad para asignación.");
            }
    }
}
