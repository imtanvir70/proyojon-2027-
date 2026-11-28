<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat;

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
                'name_bn' => 'লালমনিরহাট সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Lalmonirhat Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-023359',
                'address' => 'Lalmonirhat Sadar, Lalmonirhat',
                'division' => 'Rangpur',
                'district' => 'Lalmonirhat',
                'lat' => '25.9080103',
                'lng' => '89.4478093',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
