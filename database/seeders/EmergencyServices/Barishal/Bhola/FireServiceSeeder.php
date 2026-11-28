<?php

namespace Database\Seeders\EmergencyServices\Barishal\Bhola;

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
                'name_bn' => 'ভোলা সদর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Bhola Sadar Fire Service & Civil Defence Station',
                'phone' => '01901-023906',
                'address' => 'Bhola Sadar, Bhola',
                'division' => 'Barishal',
                'district' => 'Bhola',
                'lat' => '22.6569388',
                'lng' => '90.6625693',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
