<?php

namespace Database\Seeders\EmergencyServices\Barishal\Jhalokati;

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
                'name_bn' => 'ঝালকাঠি সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Jhalokati Sadar Fire Service & Civil Defence Station',
                'phone' => '01878-001199',
                'address' => 'Jhalokati Sadar, Jhalokati',
                'division' => 'Barishal',
                'district' => 'Jhalokati',
                'lat' => '22.6424502',
                'lng' => '90.198641',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
