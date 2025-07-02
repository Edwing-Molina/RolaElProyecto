<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $userPatient = User::where('email', 'test@example.com')->find(1);
        if ($userPatient) {
            Patient::create([
                'user_id' => $userPatient->id,
                'birth' => today(),
            ]);
        }
    
        $userPatient2 = User::where('email', 'test2@example.com')->find(2);
        if ($userPatient2) {
            Patient::create([
                'user_id' => $userPatient2->id,
                'birth' => today(),
            ]);
        }
    }
}
