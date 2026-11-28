<?php

namespace Database\Seeders\EmergencyServices\Khulna\Chuadanga;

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
                'name_bn' => 'চুয়াডাঙ্গা সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Chuadanga Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-022898',
                'address' => 'Chuadanga Sadar, Chuadanga',
                'division' => 'Khulna',
                'district' => 'Chuadanga',
                'lat' => '23.6494976',
                'lng' => '88.8415663',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
