<?php

namespace Database\Seeders\EmergencyServices\Khulna\Meherpur;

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
                'name_bn' => 'মেহেরপুর ২৫০ শয্যা জেনারেল হাসপাতাল',
                'name_en' => 'Meherpur 250-Bed General Hospital',
                'phone' => '01730-324800',
                'address' => 'Meherpur Sadar, Meherpur',
                'division' => 'Khulna',
                'district' => 'Meherpur',
                'lat' => '23.7783822',
                'lng' => '88.6426442',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
