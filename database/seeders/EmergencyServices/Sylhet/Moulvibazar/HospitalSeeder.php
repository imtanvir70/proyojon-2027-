<?php

namespace Database\Seeders\EmergencyServices\Sylhet\Moulvibazar;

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
                'name_bn' => 'মৌলভীবাজার ২৫০ শয্যা জেলা সদর হাসপাতাল',
                'name_en' => 'Moulvibazar 250-Bed District Sadar Hospital',
                'phone' => '01676-862906',
                'address' => 'Moulvibazar Sadar, Moulvibazar',
                'division' => 'Sylhet',
                'district' => 'Moulvibazar',
                'lat' => '24.4811474',
                'lng' => '91.7662744',
                'is_active' => 1,
            ],
        ];

        foreach ($services as $data) {
            EmergencyService::firstOrCreate(['phone' => $data['phone']], $data);
        }
    }
}
