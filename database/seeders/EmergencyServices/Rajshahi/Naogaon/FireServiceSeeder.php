<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Naogaon;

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
                'name_bn' => 'নওগাঁ ফায়ার সার্ভিস ও সিভিল ডিফেন্স স্টেশন',
                'name_en' => 'Naogaon Fire Service & Civil Defence Station',
                'phone' => '01901-022255',
                'address' => 'Naogaon Sadar, Naogaon',
                'division' => 'Rajshahi',
                'district' => 'Naogaon',
                'lat' => '24.805512',
                'lng' => '88.9517698',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
