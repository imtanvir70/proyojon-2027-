<?php

namespace Database\Seeders\EmergencyServices\Barishal\Barguna;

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
                'name_bn' => 'বরগুনা জেনারেল (সদর) হাসপাতাল',
                'name_en' => 'Barguna General (Sadar) Hospital',
                'phone' => '01733-498596',
                'address' => 'Barguna Sadar, Barguna',
                'division' => 'Barishal',
                'district' => 'Barguna',
                'lat' => '22.1563767',
                'lng' => '90.1279307',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
