<?php

namespace Database\Seeders\EmergencyServices\Rajshahi\Natore;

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
                'name_bn' => 'নাটোর ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => 'Natore 250-Bed District Sadar Hospital',
                'phone' => '01730-324811',
                'address' => 'Natore Sadar, Natore',
                'division' => 'Rajshahi',
                'district' => 'Natore',
                'lat' => '24.4096169',
                'lng' => '88.983378',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
