<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Gaibandha;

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
                'name_bn' => 'গাইবান্ধা ২৫০ শয্যা জেলা সদর (জেনারেল) হাসপাতাল',
                'name_en' => 'Gaibandha 250-Bed District Sadar (General) Hospital',
                'phone' => '01730-324806',
                'address' => 'Gaibandha Sadar, Gaibandha',
                'division' => 'Rangpur',
                'district' => 'Gaibandha',
                'lat' => '25.3272548',
                'lng' => '89.5376381',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
