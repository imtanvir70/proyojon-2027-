<?php

namespace Database\Seeders\EmergencyServices\Khulna\Khulna;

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
                'name_bn' => 'খুলনা বিভাগীয় ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Khulna Divisional Fire Service & Civil Defence Station',
                'phone' => '01901-020132',
                'address' => 'Boyra / Sadar, Khulna',
                'division' => 'Khulna',
                'district' => 'Khulna',
                'lat' => '22.8309942',
                'lng' => '89.5462716',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
