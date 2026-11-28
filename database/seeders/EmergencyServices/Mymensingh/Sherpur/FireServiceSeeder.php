<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Sherpur;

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
                'name_bn' => 'শেরপুর ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Sherpur Fire Service & Civil Defence Station',
                'phone' => '01901-024299',
                'address' => 'Sherpur Sadar, Sherpur',
                'division' => 'Mymensingh',
                'district' => 'Sherpur',
                'lat' => '25.0187558',
                'lng' => '90.024894',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
