<?php

namespace Database\Seeders\EmergencyServices\Barishal\Bhola;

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
                'name_bn' => 'ভোলা ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => 'Bhola 250-Bed District Sadar Hospital',
                'phone' => '01701-248190',
                'address' => 'Bhola Sadar, Bhola',
                'division' => 'Barishal',
                'district' => 'Bhola',
                'lat' => '22.6763677',
                'lng' => '90.6551902',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
