<?php

namespace Database\Seeders\EmergencyServices\Khulna\Jhenaidah;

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
                'name_bn' => 'ঝিনাইদহ সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Jhenaidah Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022844',
                'address' => 'Jhenaidah Sadar, Jhenaidah',
                'division' => 'Khulna',
                'district' => 'Jhenaidah',
                'lat' => '23.5440419',
                'lng' => '89.1651102',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
