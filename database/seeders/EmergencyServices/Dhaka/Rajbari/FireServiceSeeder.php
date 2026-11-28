<?php

namespace Database\Seeders\EmergencyServices\Dhaka\Rajbari;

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
                'name_bn' => 'রাজবাড়ী সদর ফায়ার স্টেশন',
                'name_en' => 'Rajbari Sadar Fire Station',
                'phone' => '01901-021024',
                'address' => 'Faridpur - Rajbari Highway, Rajbari - 7700',
                'division' => 'Dhaka',
                'district' => 'Rajbari',
                'lat' => '23.7470114',
                'lng' => '89.6455365',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
