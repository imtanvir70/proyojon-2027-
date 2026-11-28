<?php

namespace Database\Seeders\EmergencyServices\Barishal\Barishal;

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
                'name_bn' => 'বরিশাল সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Barishal Sadar Fire Service & Civil Defence Station',
                'phone' => '0431-56222',
                'address' => 'Barishal Sadar, Barishal',
                'division' => 'Barishal',
                'district' => 'Barishal',
                'lat' => '22.7017309',
                'lng' => '90.3741222',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
