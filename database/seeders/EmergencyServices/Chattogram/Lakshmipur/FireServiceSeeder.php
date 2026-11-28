<?php

namespace Database\Seeders\EmergencyServices\Chattogram\Lakshmipur;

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
                'name_bn' => 'লক্ষ্মীপুর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Lakshmipur Fire Service & Civil Defence Station',
                'phone' => '01901-021516',
                'address' => 'Lakshmipur Sadar, Lakshmipur',
                'division' => 'Chattogram',
                'district' => 'Lakshmipur',
                'lat' => '22.9448854',
                'lng' => '90.8243078',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
