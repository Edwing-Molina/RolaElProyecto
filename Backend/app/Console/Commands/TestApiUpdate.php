<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestApiUpdate extends Command
{
    protected $signature = 'test:api-update';
    protected $description = 'Test API update with curl-like request';

    public function handle()
    {
        $token = '2|RyqoGuMLWcRabxESklO3p19zoLZWUokq7tIFJIv7e2fb04c0';
        $baseUrl = 'http://localhost:8000'; // Assuming Laravel is running on 8000
        
        // Data como lo envía Flutter
        $data = [
            'name' => 'Test User Doctor',
            'phone' => '9999999998',
            'doctor' => [
                'description' => 'Soy un doctor actualizado',
                'clinics' => [
                    [
                        'clinic_id' => 1,
                        'office_number' => '88'
                    ]
                ]
            ],
            'specialty_ids' => [1]
        ];

        $this->info('Sending request to: ' . $baseUrl . '/api/me');
        $this->info('Data: ' . json_encode($data, JSON_PRETTY_PRINT));

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->put($baseUrl . '/api/me', $data);

            $this->info('Response Status: ' . $response->status());
            $this->info('Response Body: ' . $response->body());

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
