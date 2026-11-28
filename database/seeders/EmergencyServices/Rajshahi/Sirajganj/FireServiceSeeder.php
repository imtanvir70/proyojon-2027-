<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Sirajganj;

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
                'name_bn' => 'সিরাজগঞ্জ সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Sirajganj Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022353',
                'address' => 'Sirajganj Sadar, Sirajganj',
                'division' => 'Rajshahi',
                'district' => 'Sirajganj',
                'lat' => '24.461194',
                'lng' => '89.7073961',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'বেলকুচি ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন, সিরাজগঞ্জ',
                'name_en' => 'Belkuchi Fire Service & Civil Defence Station, Sirajganj',
                'phone' => '01901-022357',
                'address' => 'Belkuchi, Sirajganj',
                'division' => 'Rajshahi',
                'district' => 'Sirajganj',
                'lat' => '24.2854334',
                'lng' => '89.6971873',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
