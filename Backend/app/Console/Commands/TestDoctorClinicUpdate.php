<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Doctor;
use App\Models\Clinic;
use Illuminate\Support\Facades\DB;

class TestDoctorClinicUpdate extends Command
{
    protected $signature = 'test:doctor-clinic-update';
    protected $description = 'Test doctor clinic update functionality';

    public function handle()
    {
        $doctor = Doctor::find(1);
        
        if (!$doctor) {
            $this->error('Doctor with ID 1 not found');
            return;
        }

        $this->info('Doctor: ' . $doctor->user->name);
        
        // Mostrar clínicas actuales
        $this->info('Current clinics:');
        foreach ($doctor->clinics as $clinic) {
            $this->line('- ' . $clinic->name . ' (Office: ' . ($clinic->pivot->office_number ?? 'N/A') . ')');
        }

        // Probar actualización
        $this->info('Testing sync with office number 25...');
        $doctor->clinics()->sync([1 => ['office_number' => '25']]);

        // Recargar y mostrar
        $doctor->refresh();
        $this->info('Clinics after sync:');
        foreach ($doctor->clinics as $clinic) {
            $this->line('- ' . $clinic->name . ' (Office: ' . ($clinic->pivot->office_number ?? 'N/A') . ')');
        }

        // Verificar directamente en la base de datos
        $this->info('Direct database check:');
        $pivot = DB::table('doctor_clinic')
            ->where('doctor_id', 1)
            ->where('clinic_id', 1)
            ->first();
        
        if ($pivot) {
            $this->line('DB Record - Doctor ID: ' . $pivot->doctor_id . ', Clinic ID: ' . $pivot->clinic_id . ', Office: ' . ($pivot->office_number ?? 'N/A'));
        } else {
            $this->error('No pivot record found in database');
        }
    }
}
