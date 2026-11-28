<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Kurigram;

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
                'name_bn' => 'কুড়িগ্রাম ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Kurigram Fire Service & Civil Defence Station',
                'phone' => '01901-023337',
                'address' => 'Kurigram Sadar, Kurigram',
                'division' => 'Rangpur',
                'district' => 'Kurigram',
                'lat' => '25.8091529',
                'lng' => '89.6457047',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
