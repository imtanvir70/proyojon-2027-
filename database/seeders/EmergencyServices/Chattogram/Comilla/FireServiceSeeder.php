<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Comilla;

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
                'name_bn' => 'কুমিল্লা সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Comilla Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-021694',
                'address' => 'Jangalia / Sadar, Comilla',
                'division' => 'Chattogram',
                'district' => 'Cumilla',
                'lat' => '23.4638837',
                'lng' => '91.1716828',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কুমিল্লা ইপিজেড ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Comilla EPZ Fire Service & Civil Defence Station',
                'phone' => '01973-071010',
                'address' => 'EPZ Area, Comilla',
                'division' => 'Chattogram',
                'district' => 'Cumilla',
                'lat' => '23.4413423',
                'lng' => '91.178877',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'কুমিল্লা সদর দক্ষিণ ফায়ার সার্ভিস স্টেশন',
                'name_en' => 'Comilla Sadar South Fire Service Station',
                'phone' => '01556-410510',
                'address' => 'Chowara Bazar, Sadar South, Comilla',
                'division' => 'Chattogram',
                'district' => 'Cumilla',
                'lat' => '23.4106621',
                'lng' => '91.1977441',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
