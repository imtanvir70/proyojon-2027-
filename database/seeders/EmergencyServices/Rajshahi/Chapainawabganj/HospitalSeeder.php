<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Chapainawabganj;

use Illuminate\Database\Seeder;
use App\Models\EmergencyService;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'type' => 'hospital',
                'sector' => 'govt',
                'name_bn' => 'চাঁপাইনবাবগঞ্জ ২৫০ শয্যা সদর হাসপাতাল',
                'name_en' => 'Chapai Nawabganj 250-Bed Sadar Hospital',
                'phone' => '01730-324804',
                'address' => 'Chapai Nawabganj Sadar, Chapai Nawabganj',
                'division' => 'Rajshahi',
                'district' => 'Chapai Nawabganj',
                'lat' => '24.5978494',
                'lng' => '88.2654598',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
