<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Rangpur;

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
                'name_bn' => 'রংপুর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Rangpur Fire Service & Civil Defence Station',
                'phone' => '01901-020142',
                'address' => 'Rangpur Sadar, Rangpur',
                'division' => 'Rangpur',
                'district' => 'Rangpur',
                'lat' => '25.7472529',
                'lng' => '89.2590779',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
