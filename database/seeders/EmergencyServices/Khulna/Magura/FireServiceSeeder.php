<?php

namespace Database\Seeders\EmergencyServices\Khulna\Magura;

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
                'name_bn' => 'মাগুরা সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Magura Sadar Fire Service & Civil Defence Station',
                'phone' => '01704-417650',
                'address' => 'Magura Sadar, Magura',
                'division' => 'Khulna',
                'district' => 'Magura',
                'lat' => '23.4859171',
                'lng' => '89.416207',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
