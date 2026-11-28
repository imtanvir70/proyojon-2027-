<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Nilphamari;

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
                'name_bn' => 'নীলফামারী ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Nilphamari Fire Service & Civil Defence Station',
                'phone' => '01901-023307',
                'address' => 'Nilphamari Sadar, Nilphamari',
                'division' => 'Rangpur',
                'district' => 'Nilphamari',
                'lat' => '25.9412857',
                'lng' => '88.8467316',
                'is_active' => 1,
            ],
            [
                'type' => 'fire_service',
                'sector' => 'govt',
                'name_bn' => 'ডিমলা ফায়ার স্টেশন, নীলফামারী',
                'name_en' => 'Dimla Fire Station, Nilphamari',
                'phone' => '01717-975712',
                'address' => 'Dimla, Nilphamari',
                'division' => 'Rangpur',
                'district' => 'Nilphamari',
                'lat' => '26.1604057',
                'lng' => '88.9193943',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
