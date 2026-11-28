<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Rajshahi;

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
                'name_bn' => 'রাজশাহী ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Rajshahi Fire Service & Civil Defence Station',
                'phone' => '01730-336655',
                'address' => 'Rajshahi Sadar, Rajshahi',
                'division' => 'Rajshahi',
                'district' => 'Rajshahi',
                'lat' => '24.3676688',
                'lng' => '88.5898208',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
