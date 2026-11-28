<?php

namespace Database\Seeders\EmergencyServices\Rangpur\Lalmonirhat;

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
                'name_bn' => 'লালমনিরহাট ২৫০ শয্যা জেনারেল (সদর) হাসপাতাল',
                'name_en' => 'Lalmonirhat 250-Bed General (Sadar) Hospital',
                'phone' => '01730-324809',
                'address' => 'Lalmonirhat Sadar, Lalmonirhat',
                'division' => 'Rangpur',
                'district' => 'Lalmonirhat',
                'lat' => '25.9198854',
                'lng' => '89.4559009',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
