<?php

namespace Database\Seeders\EmergencyServices\Khulna\Bagerhat;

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
                'name_bn' => 'বাগেরহাট সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Bagerhat Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022768',
                'address' => 'Bagerhat Sadar, Bagerhat',
                'division' => 'Khulna',
                'district' => 'Bagerhat',
                'lat' => '22.6591602',
                'lng' => '89.7873448',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
