<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Gaibandha;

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
                'name_bn' => 'গাইবান্ধা সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Gaibandha Sadar Fire Service & Civil Defence Station',
                'phone' => '0541-52224',
                'address' => 'Gaibandha Sadar, Gaibandha',
                'division' => 'Rangpur',
                'district' => 'Gaibandha',
                'lat' => '25.3293045',
                'lng' => '89.538937',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
