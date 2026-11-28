<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Brahmanbaria;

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
                'name_bn' => 'নন্দনকানন (ব্রাহ্মণবাড়িয়া সদর) ফায়ার স্টেশন',
                'name_en' => 'Brahmanbaria Sadar (Nandankanan) Fire Service Station',
                'phone' => '01901-021734',
                'address' => 'Nandankanan, Brahmanbaria Sadar, Brahmanbaria',
                'division' => 'Chattogram',
                'district' => 'Brahmanbaria',
                'lat' => '23.9734228',
                'lng' => '91.1101966',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
