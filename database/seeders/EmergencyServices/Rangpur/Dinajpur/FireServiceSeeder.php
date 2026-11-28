<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Dinajpur;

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
                'name_bn' => 'দিনাজপুর সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Dinajpur Sadar Fire Service & Civil Defence Station',
                'phone' => '01730-009120',
                'address' => 'Dinajpur Sadar, Dinajpur',
                'division' => 'Rangpur',
                'district' => 'Dinajpur',
                'lat' => '25.6304984',
                'lng' => '88.6350654',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
