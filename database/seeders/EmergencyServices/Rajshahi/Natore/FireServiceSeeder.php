<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Natore;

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
                'name_bn' => 'নাটোর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Natore Fire Service & Civil Defence Station',
                'phone' => '01901-022283',
                'address' => 'Rajshahi-Dhaka Hwy, Natore Sadar, Natore',
                'division' => 'Rajshahi',
                'district' => 'Natore',
                'lat' => '24.4120272',
                'lng' => '88.9914334',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
