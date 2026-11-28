<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Faridpur;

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
                'name_bn' => 'ফরিদপুর সদর ফায়ার স্টেশন',
                'name_en' => 'Faridpur Sadar Fire Station',
                'phone' => '01901-020996',
                'address' => 'Dhaka - Faridpur Highway, Faridpur',
                'division' => 'Dhaka',
                'district' => 'Faridpur',
                'lat' => '23.6040593',
                'lng' => '89.8360725',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'মধুখালী ফায়ার স্টেশন',
                'name_en' => 'Madhukhali Fire Station',
                'phone' => '01901-021014',
                'address' => 'Magura - Faridpur Highway, Madhukhali, Faridpur - 7850',
                'division' => 'Dhaka',
                'district' => 'Faridpur',
                'lat' => '23.53715',
                'lng' => '89.6541397',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
