<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Joypurhat;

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
                'name_bn' => 'জয়পুরহাট ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Joypurhat Fire Service & Civil Defence Station',
                'phone' => '01901-022299',
                'address' => 'Joypurhat Sadar, Joypurhat',
                'division' => 'Rajshahi',
                'district' => 'Joypurhat',
                'lat' => '25.1044825',
                'lng' => '89.0256249',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
