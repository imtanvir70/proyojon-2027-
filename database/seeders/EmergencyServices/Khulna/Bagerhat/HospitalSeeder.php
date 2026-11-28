<?php

namespace Database\Seeders\EmergencyServices\Khulna\Bagerhat;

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
                'name_bn' => 'বাগেরহাট ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => 'Bagerhat 250-Bed District Sadar Hospital',
                'phone' => '01701-248222',
                'address' => 'Bagerhat Sadar, Bagerhat',
                'division' => 'Khulna',
                'district' => 'Bagerhat',
                'lat' => '22.6706929',
                'lng' => '89.7660496',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
