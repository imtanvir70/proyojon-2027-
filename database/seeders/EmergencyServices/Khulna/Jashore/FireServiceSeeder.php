<?php

namespace Database\Seeders\EmergencyServices\Khulna\Jashore;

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
                'name_bn' => 'যশোর সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Jashore Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022813',
                'address' => 'Jashore Sadar, Jashore',
                'division' => 'Khulna',
                'district' => 'Jashore',
                'lat' => '23.1611626',
                'lng' => '89.2099685',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
