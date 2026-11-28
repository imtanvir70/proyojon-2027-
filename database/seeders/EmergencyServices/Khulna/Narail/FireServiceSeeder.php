<?php

namespace Database\Seeders\EmergencyServices\Khulna\Narail;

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
                'name_bn' => 'নড়াইল সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Narail Sadar Fire Service & Civil Defence Station',
                'phone' => '01720-944805',
                'address' => 'Narail Sadar, Narail',
                'division' => 'Khulna',
                'district' => 'Narail',
                'lat' => '23.1719122',
                'lng' => '89.5003573',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
