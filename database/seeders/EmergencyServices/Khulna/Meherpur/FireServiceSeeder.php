<?php

namespace Database\Seeders\EmergencyServices\Khulna\Meherpur;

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
                'name_bn' => 'মেহেরপুর সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Meherpur Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022892',
                'address' => 'Meherpur Sadar, Meherpur',
                'division' => 'Khulna',
                'district' => 'Meherpur',
                'lat' => '23.7705334',
                'lng' => '88.6411687',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
