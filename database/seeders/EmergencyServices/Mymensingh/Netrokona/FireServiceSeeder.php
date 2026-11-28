<?php

namespace Database\Seeders\EmergencyServices\Mymensingh\Netrokona;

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
                'name_bn' => 'নেত্রকোণা ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Netrokona Fire Service & Civil Defence Station',
                'phone' => '01901-024255',
                'address' => 'Netrokona Sadar, Netrokona',
                'division' => 'Mymensingh',
                'district' => 'Netrokona',
                'lat' => '24.8820836',
                'lng' => '90.7360575',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
