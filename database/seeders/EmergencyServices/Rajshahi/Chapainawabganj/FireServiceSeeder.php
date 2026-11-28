<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj;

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
                'name_bn' => 'শিবগঞ্জ ফায়ার সার্ভিস স্টেশন, চাঁপাইনবাবগঞ্জ',
                'name_en' => 'Shibganj Fire Service Station, Chapai Nawabganj',
                'phone' => '01901-022317',
                'address' => 'Shibganj, Chapai Nawabganj',
                'division' => 'Rajshahi',
                'district' => 'Chapai Nawabganj',
                'lat' => '24.6922317',
                'lng' => '88.1567499',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
