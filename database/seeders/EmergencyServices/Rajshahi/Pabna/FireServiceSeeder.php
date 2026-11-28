<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Pabna;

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
                'name_bn' => 'পাবনা ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Pabna Fire Service & Civil Defence Station',
                'phone' => '01901-022325',
                'address' => 'Pabna Sadar, Pabna',
                'division' => 'Rajshahi',
                'district' => 'Pabna',
                'lat' => '23.9985598',
                'lng' => '89.2369034',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
