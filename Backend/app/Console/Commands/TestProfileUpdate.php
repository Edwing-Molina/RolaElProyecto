<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProfileController;
use App\Models\User;
use App\Models\Doctor;

class TestProfileUpdate extends Command
{
    protected $signature = 'test:profile-update';
    protected $description = 'Test profile update with clinics data';

    public function handle()
    {
        $user = User::find(3); // User with doctor profile
        
        if (!$user || !$user->doctor) {
            $this->error('User with doctor not found');
            return;
        }

        $this->info('Testing profile update for user: ' . $user->name);
        
        // Mostrar estado actual
        $this->info('Current doctor clinics:');
        foreach ($user->doctor->clinics as $clinic) {
            $this->line('- ' . $clinic->name . ' (Office: ' . ($clinic->pivot->office_number ?? 'N/A') . ')');
        }

        // Simular request data como viene del frontend (Flutter)
        $requestData = [
            'name' => $user->name,
            'phone' => $user->phone,
            'doctor' => [
                'description' => $user->doctor->description ?? 'Test description',
                'clinics' => [
                    [
                        'clinic_id' => 1,
                        'office_number' => '77'
                    ]
                ]
            ],
            'specialty_ids' => [1], // Assuming specialty ID 1 exists
        ];

        $this->info('Request data to be sent:');
        $this->line(json_encode($requestData, JSON_PRETTY_PRINT));

        // Crear request mock
        $request = new Request();
        $request->replace($requestData);
        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        try {
            $controller = new ProfileController();
            $response = $controller->update($request);
            
            $this->info('Response status: ' . $response->getStatusCode());
            $this->info('Response data: ' . $response->getContent());

            // Verificar cambios
            $user->refresh();
            $this->info('Doctor clinics after update:');
            foreach ($user->doctor->clinics as $clinic) {
                $this->line('- ' . $clinic->name . ' (Office: ' . ($clinic->pivot->office_number ?? 'N/A') . ')');
            }

        } catch (\Exception $e) {
            $this->error('Error during update: ' . $e->getMessage());
        }
    }
}
