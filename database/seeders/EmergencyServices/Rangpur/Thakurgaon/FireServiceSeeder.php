<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Thakurgaon;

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
                'name_bn' => 'ঠাকুরগাঁও ফায়ার স্টেশন',
                'name_en' => 'Thakurgaon Fire Station',
                'phone' => '01730-009131',
                'address' => 'Thakurgaon Sadar, Thakurgaon',
                'division' => 'Rangpur',
                'district' => 'Thakurgaon',
                'lat' => '26.0297261',
                'lng' => '88.4745231',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
