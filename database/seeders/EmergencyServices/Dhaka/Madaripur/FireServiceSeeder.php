<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Madaripur;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class FireServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'টেকেরহাট স্থল কাম নদী ফায়ার স্টেশন',
                'name_en' => 'Tekerhat Port Land-cum-River Fire Station',
                'phone' => '01901-021040',
                'address' => 'Dhaka-Barishal Highway, Tekerhat, Rajoir, Madaripur',
                'division' => 'Dhaka',
                'district' => 'Madaripur',
                'lat' => '23.2327727',
                'lng' => '90.0234244',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
